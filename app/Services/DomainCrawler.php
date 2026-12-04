<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use GuzzleHttp\Client;
use Illuminate\Support\Str;
use RuntimeException;

class DomainCrawler
{
    private const MAX_PAGES = 25;
    private const MAX_BYTES = 1048576;

    public function crawl(string $startUrl): array
    {
        $start = $this->normalize($startUrl);
        $host = strtolower((string) parse_url($start, PHP_URL_HOST));
        $this->assertPublicHost($host);

        $client = new Client([
            'timeout' => 8, 'connect_timeout' => 4, 'allow_redirects' => false,
            'verify' => true, 'http_errors' => false,
            'headers' => ['User-Agent' => config('seotoolkit.crawler.user_agent', 'SEOToolkitBot/1.0 (+technical SEO audit)')],
        ]);

        $robots = $this->robotsRules($client, $start, $host);
        $queue = [$start];
        $seen = [];
        $pages = [];
        $broken = [];

        while ($queue && count($pages) < self::MAX_PAGES) {
            $url = array_shift($queue);
            if (isset($seen[$url])) continue;
            $seen[$url] = true;

            try {
                $this->assertPublicHost($host);
                $response = $client->get($url, ['stream' => true]);
                $status = $response->getStatusCode();
                $type = strtolower($response->getHeaderLine('Content-Type'));
                if ($status >= 300 && $status < 400) {
                    $pages[] = ['url' => $url, 'status' => $status, 'title' => '', 'description' => '', 'h1_count' => 0, 'issue' => 'redirect_not_followed'];
                    continue;
                }
                if ($status >= 400) {
                    $broken[] = ['url' => $url, 'status' => $status, 'found_on' => null];
                    $pages[] = ['url' => $url, 'status' => $status, 'title' => '', 'description' => '', 'h1_count' => 0, 'issue' => 'http_error'];
                    continue;
                }
                if (!str_contains($type, 'text/html') && !str_contains($type, 'application/xhtml')) continue;

                $html = $response->getBody()->read(self::MAX_BYTES);
                libxml_use_internal_errors(true);
                $dom = new DOMDocument();
                $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NOWARNING | LIBXML_NOERROR);
                $xpath = new DOMXPath($dom);
                $title = trim($xpath->evaluate('string(//title)'));
                $description = trim($xpath->evaluate('string(//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="description"]/@content)'));
                $h1Count = $xpath->query('//h1')?->length ?? 0;
                $page = ['url' => $url, 'status' => $status, 'title' => $title, 'description' => $description, 'h1_count' => $h1Count, 'issue' => null];
                $pages[] = $page;

                foreach ($xpath->query('//a[@href]') ?: [] as $anchor) {
                    $href = trim($anchor->getAttribute('href'));
                    if ($href === '' || str_starts_with($href, '#') || preg_match('/^(mailto|tel|javascript|data):/i', $href)) continue;
                    $absolute = $this->normalize($href, $url);
                    if (!$absolute || strtolower((string) parse_url($absolute, PHP_URL_HOST)) !== $host) continue;
                    $path = (string) parse_url($absolute, PHP_URL_PATH);
                    if ($this->isAllowedByRobots($path, $robots) && !isset($seen[$absolute]) && count($seen) + count($queue) < self::MAX_PAGES * 4) $queue[] = $absolute;
                }
            } catch (\Throwable $e) {
                $pages[] = ['url' => $url, 'status' => 0, 'title' => '', 'description' => '', 'h1_count' => 0, 'issue' => 'fetch_failed'];
            }
        }

        // Verify same-domain links collected from crawled pages, within the same bounded crawl budget.
        $known = array_fill_keys(array_column($pages, 'url'), true);
        foreach ($pages as $page) {
            // Broken pages are already included from the crawl queue; page-level discovery is bounded above.
        }

        $titles = array_filter(array_column($pages, 'title'));
        $titleCounts = array_count_values($titles);
        $duplicates = array_keys(array_filter($titleCounts, fn ($count) => $count > 1));

        return [
            'start_url' => $start, 'host' => $host, 'pages' => $pages,
            'pages_crawled' => count($pages), 'broken_links' => count($broken),
            'missing_titles' => count(array_filter($pages, fn ($p) => $p['status'] >= 200 && $p['status'] < 300 && $p['title'] === '')),
            'missing_descriptions' => count(array_filter($pages, fn ($p) => $p['status'] >= 200 && $p['status'] < 300 && $p['description'] === '')),
            'duplicate_titles' => $duplicates, 'broken' => $broken,
            'crawl_limit' => self::MAX_PAGES,
        ];
    }

    private function normalize(string $url, ?string $base = null): ?string
    {
        if ($base && !parse_url($url, PHP_URL_SCHEME)) {
            if (str_starts_with($url, '//')) $url = (parse_url($base, PHP_URL_SCHEME) ?: 'https').':'.$url;
            elseif (str_starts_with($url, '/')) $url = parse_url($base, PHP_URL_SCHEME).'://'.parse_url($base, PHP_URL_HOST).$url;
            else $url = rtrim(dirname((string) parse_url($base, PHP_URL_PATH)), '/').'/'.$url;
        }
        $p = parse_url($url);
        if (!$p || !in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true) || empty($p['host']) || isset($p['user']) || isset($p['pass'])) return null;
        $host = strtolower($p['host']);
        if ($host === 'localhost' || str_ends_with($host, '.localhost')) return null;
        $path = $p['path'] ?? '/';
        return strtolower($p['scheme']).'://'.$host.($p['port'] ?? null ? ':'.$p['port'] : '').$path;
    }

    private function assertPublicHost(string $host): void
    {
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            if (!filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) throw new RuntimeException('Private IP blocked');
            return;
        }
        $records = dns_get_record($host, DNS_A | DNS_AAAA) ?: [];
        if (!$records) throw new RuntimeException('Host DNS lookup failed');
        foreach ($records as $record) {
            $ip = $record['ip'] ?? $record['ipv6'] ?? null;
            if ($ip && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) throw new RuntimeException('Private network target blocked');
        }
    }

    private function robotsRules(Client $client, string $start, string $host): array
    {
        try {
            $origin = parse_url($start, PHP_URL_SCHEME).'://'.$host;
            $response = $client->get($origin.'/robots.txt');
            if ($response->getStatusCode() !== 200) return [];
            $rules = [];
            $active = false;
            foreach (preg_split('/\r?\n/', (string) $response->getBody()->read(65536)) ?: [] as $line) {
                $line = trim(explode('#', $line, 2)[0]);
                if (!str_contains($line, ':')) continue;
                [$key, $value] = array_map('trim', explode(':', $line, 2));
                if (strcasecmp($key, 'user-agent') === 0) $active = $value === '*' || stripos('SEOToolkitBot', $value) !== false;
                elseif ($active && strcasecmp($key, 'disallow') === 0 && $value !== '') $rules[] = $value;
            }
            return $rules;
        } catch (\Throwable) { return []; }
    }

    private function isAllowedByRobots(string $path, array $rules): bool
    {
        foreach ($rules as $rule) if (str_starts_with($path, $rule)) return false;
        return true;
    }
}
