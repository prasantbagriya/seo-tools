<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use RuntimeException;

class DomainCrawler
{
    private const DEFAULT_MAX_PAGES = 25;
    private const MAX_SITEMAPS = 5;

    public function crawl(string $startUrl): array
    {
        $start = $this->normalize($startUrl);
        if ($start === null) throw new RuntimeException('Enter a valid public HTTP(S) URL.');

        $host = strtolower((string) parse_url($start, PHP_URL_HOST));
        $origin = $this->origin($start);
        $this->assertPublicHost($host);

        $maxPages = max(1, min(250, (int) config('seotoolkit.crawler.max_pages', self::DEFAULT_MAX_PAGES)));
        $maxBytes = max(65536, min(5242880, (int) config('seotoolkit.crawler.max_bytes', 1048576)));
        $client = new Client([
            'timeout' => (int) config('seotoolkit.crawler.timeout', 10),
            'connect_timeout' => 5,
            'allow_redirects' => false,
            'verify' => true,
            'http_errors' => false,
            'headers' => ['User-Agent' => config('seotoolkit.crawler.user_agent', 'SEOToolkitBot/1.0 (+technical SEO audit)')],
        ]);

        [$robotsRules, $sitemaps] = $this->robotsData($client, $origin, $host);
        $sitemaps = array_slice(array_values(array_unique(array_merge($sitemaps, [$origin.'/sitemap.xml']))), 0, self::MAX_SITEMAPS);
        $queue = [$start];
        foreach ($sitemaps as $sitemap) {
            $sitemapPath = (string) (parse_url($sitemap, PHP_URL_PATH) ?: '/');
            if (! $this->isAllowedByRobots($sitemapPath, $robotsRules)) continue;
            foreach ($this->sitemapUrls($client, $sitemap, $host, $origin, $maxBytes) as $url) {
                if (count($queue) >= $maxPages) break 2;
                $queue[] = $url;
            }
        }

        $seen = [];
        $pages = [];
        $broken = [];
        $internalLinks = 0;
        $skippedRobots = 0;

        while ($queue !== [] && count($pages) < $maxPages) {
            $url = array_shift($queue);
            $url = $this->normalize($url);
            if ($url === null || isset($seen[$url])) continue;
            $seen[$url] = true;

            $path = (string) (parse_url($url, PHP_URL_PATH) ?: '/');
            if (! $this->isAllowedByRobots($path, $robotsRules)) {
                $skippedRobots++;
                continue;
            }

            try {
                $this->assertPublicHost($host);
                $response = $client->get($url, ['stream' => true]);
                $status = $response->getStatusCode();
                $type = strtolower($response->getHeaderLine('Content-Type'));
                $body = $response->getBody()->read($maxBytes);
                $record = [
                    'url' => $url, 'status' => $status, 'title' => '', 'description' => '',
                    'h1_count' => 0, 'canonical' => '', 'robots' => '', 'word_count' => 0,
                    'images' => 0, 'images_missing_alt' => 0, 'issue_codes' => [],
                ];

                if ($status >= 400) {
                    $broken[] = ['url' => $url, 'status' => $status];
                    $record['issue_codes'][] = 'http_error';
                } elseif ($status >= 300 && $status < 400) {
                    $record['issue_codes'][] = 'redirect_not_followed';
                } elseif (str_contains($type, 'text/html') || str_contains($type, 'application/xhtml')) {
                    [$record, $links] = $this->inspectHtml($url, $body, $record);
                    foreach ($links as $link) {
                        $internalLinks++;
                        if (! isset($seen[$link]) && count($seen) + count($queue) < $maxPages * 3) $queue[] = $link;
                    }
                } else {
                    continue;
                }

                $pages[] = $record;
            } catch (\Throwable) {
                $pages[] = [
                    'url' => $url, 'status' => 0, 'title' => '', 'description' => '',
                    'h1_count' => 0, 'canonical' => '', 'robots' => '', 'word_count' => 0,
                    'images' => 0, 'images_missing_alt' => 0, 'issue_codes' => ['fetch_failed'],
                ];
            }
        }

        $successful = array_filter($pages, fn ($page) => $page['status'] >= 200 && $page['status'] < 300);
        $titleCounts = array_count_values(array_filter(array_column($pages, 'title')));
        $descriptionCounts = array_count_values(array_filter(array_column($pages, 'description')));
        $duplicateTitles = array_keys(array_filter($titleCounts, fn ($count) => $count > 1));
        $duplicateDescriptions = array_keys(array_filter($descriptionCounts, fn ($count) => $count > 1));

        $summary = [
            'pages_crawled' => count($pages),
            'broken_links' => count($broken),
            'missing_titles' => count(array_filter($successful, fn ($page) => $page['title'] === '')),
            'missing_descriptions' => count(array_filter($successful, fn ($page) => $page['description'] === '')),
            'missing_h1' => count(array_filter($successful, fn ($page) => $page['h1_count'] === 0)),
            'multiple_h1' => count(array_filter($successful, fn ($page) => $page['h1_count'] > 1)),
            'missing_canonical' => count(array_filter($successful, fn ($page) => $page['canonical'] === '')),
            'noindex_pages' => count(array_filter($successful, fn ($page) => stripos($page['robots'], 'noindex') !== false)),
            'images_missing_alt' => array_sum(array_column($pages, 'images_missing_alt')),
            'duplicate_title_groups' => count($duplicateTitles),
            'duplicate_description_groups' => count($duplicateDescriptions),
            'internal_links_discovered' => $internalLinks,
            'robots_blocked' => $skippedRobots,
            'total_issues' => array_sum(array_map(fn ($page) => count($page['issue_codes']), $pages)),
        ];

        return [
            'start_url' => $start, 'host' => $host, 'pages' => $pages,
            'pages_crawled' => count($pages), 'broken_links' => count($broken),
            'missing_titles' => $summary['missing_titles'],
            'missing_descriptions' => $summary['missing_descriptions'],
            'duplicate_titles' => $duplicateTitles,
            'duplicate_descriptions' => $duplicateDescriptions,
            'broken' => $broken, 'summary' => $summary,
            'crawl_limit' => $maxPages,
            'sitemaps_checked' => $sitemaps,
        ];
    }

    private function inspectHtml(string $url, string $html, array $record): array
    {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NOWARNING | LIBXML_NOERROR);
        $xpath = new DOMXPath($dom);

        $title = trim($xpath->evaluate('string(//title)'));
        $description = trim($xpath->evaluate('string(//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="description"]/@content)'));
        $canonical = trim($xpath->evaluate('string(//link[contains(concat(" ",normalize-space(translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"))," ")," canonical ")]/@href)'));
        $robots = trim($xpath->evaluate('string(//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="robots"]/@content)'));
        $h1Count = $xpath->query('//h1')?->length ?? 0;
        $images = $xpath->query('//img');
        $missingAlt = 0;
        foreach ($images ?: [] as $image) {
            if (! $image->hasAttribute('alt') || trim($image->getAttribute('alt')) === '') $missingAlt++;
        }
        $text = trim(preg_replace('/\s+/u', ' ', $xpath->evaluate('string(//body)')) ?? '');
        $wordCount = $text === '' ? 0 : count(preg_split('/\s+/u', $text) ?: []);
        $codes = [];

        if ($title === '') $codes[] = 'missing_title';
        elseif (mb_strlen($title) > 60 || mb_strlen($title) < 30) $codes[] = 'title_length';
        if ($description === '') $codes[] = 'missing_description';
        elseif (mb_strlen($description) > 160 || mb_strlen($description) < 70) $codes[] = 'description_length';
        if ($h1Count === 0) $codes[] = 'missing_h1';
        if ($h1Count > 1) $codes[] = 'multiple_h1';
        if ($canonical === '') $codes[] = 'missing_canonical';
        if ($missingAlt > 0) $codes[] = 'missing_image_alt';
        if (stripos($robots, 'noindex') !== false) $codes[] = 'noindex';
        if ($wordCount < 300) $codes[] = 'low_word_count';

        $record['title'] = $title;
        $record['description'] = $description;
        $record['h1_count'] = $h1Count;
        $record['canonical'] = $canonical;
        $record['robots'] = $robots;
        $record['word_count'] = $wordCount;
        $record['images'] = $images?->length ?? 0;
        $record['images_missing_alt'] = $missingAlt;
        $record['issue_codes'] = $codes;

        $links = [];
        foreach ($xpath->query('//a[@href]') ?: [] as $anchor) {
            $href = trim($anchor->getAttribute('href'));
            if ($href === '' || str_starts_with($href, '#') || preg_match('/^(mailto|tel|javascript|data):/i', $href)) continue;
            $absolute = $this->normalize($href, $url);
            if ($absolute !== null && strtolower((string) parse_url($absolute, PHP_URL_HOST)) === strtolower((string) parse_url($url, PHP_URL_HOST))) {
                $links[] = $absolute;
            }
        }

        return [$record, array_values(array_unique($links))];
    }

    private function robotsData(Client $client, string $origin, string $host): array
    {
        try {
            $this->assertPublicHost($host);
            $response = $client->get($origin.'/robots.txt', ['http_errors' => false]);
            if ($response->getStatusCode() >= 500) return [['/'], []];
            if ($response->getStatusCode() !== 200) return [[], []];
            $rules = [];
            $sitemaps = [];
            $active = false;
            foreach (preg_split('/\r?\n/', (string) $response->getBody()->read(65536)) ?: [] as $line) {
                $line = trim(explode('#', $line, 2)[0]);
                if (! str_contains($line, ':')) continue;
                [$key, $value] = array_map('trim', explode(':', $line, 2));
                if (strcasecmp($key, 'user-agent') === 0) $active = $value === '*' || stripos('SEOToolkitBot', $value) !== false;
                elseif ($active && strcasecmp($key, 'disallow') === 0 && $value !== '') $rules[] = $value;
                elseif (strcasecmp($key, 'sitemap') === 0 && filter_var($value, FILTER_VALIDATE_URL)) $sitemaps[] = $value;
            }
            return [$rules, $sitemaps];
        } catch (\Throwable) {
            return [['/'], []];
        }
    }

    private function sitemapUrls(Client $client, string $sitemap, string $host, string $origin, int $maxBytes, int $depth = 0): array
    {
        $normalized = $this->normalize($sitemap);
        if ($normalized === null || strtolower((string) parse_url($normalized, PHP_URL_HOST)) !== $host || $this->origin($normalized) !== $origin) return [];
        try {
            $this->assertPublicHost($host);
            $response = $client->get($normalized, ['http_errors' => false, 'stream' => true]);
            if ($response->getStatusCode() !== 200) return [];
            $xml = $response->getBody()->read(min($maxBytes, 1048576));
            $dom = new DOMDocument();
            if (! @$dom->loadXML($xml, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR)) return [];
            $xpath = new DOMXPath($dom);
            if ($depth < 2 && $xpath->query('/*[local-name()="sitemapindex"]')->length > 0) {
                $nested = [];
                foreach ($xpath->query('//*[local-name()="sitemap"]/*[local-name()="loc"]') ?: [] as $node) {
                    $nestedUrl = trim($node->textContent);
                    if ($nestedUrl !== '') $nested = array_merge($nested, $this->sitemapUrls($client, $nestedUrl, $host, $origin, $maxBytes, $depth + 1));
                    if (count($nested) >= 100) break;
                }
                return array_slice(array_values(array_unique($nested)), 0, 100);
            }
            $urls = [];
            foreach ($xpath->query('//*[local-name()="url"]/*[local-name()="loc"]') ?: [] as $node) {
                $url = $this->normalize(trim($node->textContent));
                if ($url !== null && strtolower((string) parse_url($url, PHP_URL_HOST)) === $host && $this->origin($url) === $origin) $urls[] = $url;
            }
            return array_slice(array_values(array_unique($urls)), 0, 100);
        } catch (\Throwable) {
            return [];
        }
    }

    private function isAllowedByRobots(string $path, array $rules): bool
    {
        foreach ($rules as $rule) {
            if ($rule !== '' && str_starts_with($path, $rule)) return false;
        }
        return true;
    }

    private function assertPublicHost(string $host): void
    {
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            if (! filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) throw new RuntimeException('Private IP blocked');
            return;
        }
        $records = dns_get_record($host, DNS_A | DNS_AAAA) ?: [];
        if ($records === []) throw new RuntimeException('Host DNS lookup failed');
        foreach ($records as $record) {
            $ip = $record['ip'] ?? $record['ipv6'] ?? null;
            if ($ip && ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) throw new RuntimeException('Private network target blocked');
        }
    }

    private function normalize(string $url, ?string $base = null): ?string
    {
        try {
            $uri = new Uri($url);
            if ($base !== null) $uri = UriResolver::resolve(new Uri($base), $uri);
            $uri = $uri->withFragment('');
            $scheme = strtolower($uri->getScheme());
            $host = strtolower($uri->getHost());
            if (! in_array($scheme, ['http', 'https'], true) || $host === '' || $uri->getUserInfo() !== '') return null;
            if ($host === 'localhost' || str_ends_with($host, '.localhost')) return null;
            $port = $uri->getPort();
            $defaultPort = $scheme === 'https' ? 443 : 80;
            if ($port !== null && $port !== $defaultPort) return null;
            $path = $uri->getPath() ?: '/';
            return (string) $uri->withScheme($scheme)->withHost($host)->withPath($path);
        } catch (\Throwable) {
            return null;
        }
    }

    private function origin(string $url): string
    {
        $uri = new Uri($url);
        return $uri->getScheme().'://'.$uri->getHost().($uri->getPort() ? ':'.$uri->getPort() : '');
    }
}
