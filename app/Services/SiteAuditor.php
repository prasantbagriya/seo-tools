<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Str;
use RuntimeException;

class SiteAuditor
{
    /**
     * Fetch and inspect one public HTML page. Network access is restricted to public IPs
     * to reduce SSRF risk; redirects are disabled and checked manually.
     *
     * @throws GuzzleException|RuntimeException
     */
    public function audit(string $url): array
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || empty($parts['host'])) {
            throw new RuntimeException('Only absolute HTTP(S) URLs are supported.');
        }

        $host = strtolower($parts['host']);
        if ($host === 'localhost' || str_ends_with($host, '.localhost') || filter_var($host, FILTER_VALIDATE_IP) && ! filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            throw new RuntimeException('Private or local hosts cannot be crawled.');
        }

        foreach (gethostbynamel($host) ?: [] as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                throw new RuntimeException('The target resolves to a private network address.');
            }
        }

        $client = new Client([
            'timeout' => config('seotoolkit.crawler.timeout', 12),
            'connect_timeout' => 5,
            'allow_redirects' => false,
            'verify' => true,
            'headers' => ['User-Agent' => config('seotoolkit.crawler.user_agent')],
        ]);
        $response = $client->get($url, ['http_errors' => false, 'stream' => true]);
        $status = $response->getStatusCode();
        $body = $response->getBody()->read(config('seotoolkit.crawler.max_bytes', 2097152));
        $contentType = strtolower($response->getHeaderLine('Content-Type'));

        if ($status >= 300 && $status < 400) {
            $location = $response->getHeaderLine('Location');
            $issues = [['severity' => 'warning', 'code' => 'redirect', 'title' => 'Page redirects', 'description' => 'The URL responds with a redirect'.($location ? ' to '.$location : '').'. Audit the final destination separately.']];
            return $this->report($url, $host, $status, $issues, ['content_type' => $contentType, 'redirect' => $location]);
        }

        if ($status >= 400) {
            $issues = [['severity' => 'critical', 'code' => 'http_status', 'title' => 'HTTP error response', 'description' => "The page returned HTTP {$status}."]];
            return $this->report($url, $host, $status, $issues, ['content_type' => $contentType]);
        }

        if (! str_contains($contentType, 'text/html') && ! str_contains($contentType, 'application/xhtml')) {
            throw new RuntimeException('The URL did not return an HTML document.');
        }

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.$body, LIBXML_NOWARNING | LIBXML_NOERROR);
        $xpath = new DOMXPath($dom);
        $title = trim($xpath->evaluate('string(//title)'));
        $description = trim($xpath->evaluate('string(//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="description"]/@content)'));
        $canonical = trim($xpath->evaluate('string(//link[contains(concat(" ", normalize-space(translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")), " "), " canonical ")]/@href)'));
        $robots = trim($xpath->evaluate('string(//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="robots"]/@content)'));
        $h1Nodes = $xpath->query('//h1');
        $h1Count = $h1Nodes?->length ?? 0;
        $images = $xpath->query('//img');
        $missingAlt = 0;
        foreach ($images ?: [] as $image) {
            if (! $image->hasAttribute('alt') || trim($image->getAttribute('alt')) === '') $missingAlt++;
        }
        $links = $xpath->query('//a[@href]');
        $linkCount = $links?->length ?? 0;
        $wordText = trim(preg_replace('/\s+/u', ' ', $xpath->evaluate('string(//body)')) ?? '');
        $wordCount = $wordText === '' ? 0 : count(preg_split('/\s+/u', $wordText) ?: []);
        $issues = [];

        if ($title === '') $issues[] = $this->issue('critical', 'missing_title', 'Missing title tag', 'Add a unique, descriptive title element.');
        elseif (mb_strlen($title) < 30 || mb_strlen($title) > 60) $issues[] = $this->issue('warning', 'title_length', 'Title length needs review', 'The title is '.mb_strlen($title).' characters. A useful target is roughly 30–60 characters.');
        if ($description === '') $issues[] = $this->issue('warning', 'missing_description', 'Missing meta description', 'Write a unique, useful meta description for this page.');
        elseif (mb_strlen($description) < 70 || mb_strlen($description) > 160) $issues[] = $this->issue('notice', 'description_length', 'Meta description length needs review', 'The description is '.mb_strlen($description).' characters. Review it for clarity and useful search snippets.');
        if ($h1Count === 0) $issues[] = $this->issue('critical', 'missing_h1', 'Missing H1 heading', 'Add one clear primary heading that describes the page.');
        elseif ($h1Count > 1) $issues[] = $this->issue('warning', 'multiple_h1', 'Multiple H1 headings', "Found {$h1Count} H1 headings. Ensure the page has a clear primary heading.");
        if ($canonical === '') $issues[] = $this->issue('warning', 'missing_canonical', 'Missing canonical URL', 'Add a canonical link when this page has a preferred URL.');
        if (stripos($robots, 'noindex') !== false) $issues[] = $this->issue('critical', 'noindex', 'Page is marked noindex', 'The robots meta directive contains noindex; verify that this is intentional.');
        if ($missingAlt > 0) $issues[] = $this->issue('warning', 'missing_image_alt', 'Images missing alternative text', "{$missingAlt} of ".($images?->length ?? 0)." images have empty or missing alt attributes.");
        if ($wordCount < 300) $issues[] = $this->issue('notice', 'low_word_count', 'Low visible text content', "The page contains approximately {$wordCount} visible words. Check whether it fully satisfies the search intent.");
        if ($linkCount === 0) $issues[] = $this->issue('notice', 'no_links', 'No crawlable links found', 'Add relevant internal navigation links where useful.');

        $metrics = [
            'http_status' => $status, 'content_type' => $contentType, 'title' => $title,
            'title_length' => mb_strlen($title), 'description' => $description,
            'description_length' => mb_strlen($description), 'h1_count' => $h1Count,
            'canonical' => $canonical, 'robots' => $robots, 'images' => $images?->length ?? 0,
            'images_missing_alt' => $missingAlt, 'links' => $linkCount, 'word_count' => $wordCount,
            'response_bytes' => strlen($body),
        ];

        return $this->report($url, $host, $status, $issues, $metrics);
    }

    private function issue(string $severity, string $code, string $title, string $description): array
    {
        return compact('severity', 'code', 'title', 'description');
    }

    private function report(string $url, string $host, int $status, array $issues, array $metrics): array
    {
        $penalty = collect($issues)->sum(fn ($issue) => match ($issue['severity']) {
            'critical' => 20, 'warning' => 10, 'notice' => 3, default => 0,
        });
        $score = max(0, 100 - $penalty);

        return [
            'url' => $url, 'host' => $host, 'score' => $score, 'status' => $status,
            'summary' => ['total_issues' => count($issues), 'critical' => collect($issues)->where('severity', 'critical')->count(), 'warnings' => collect($issues)->where('severity', 'warning')->count(), 'notices' => collect($issues)->where('severity', 'notice')->count()],
            'issues' => $issues, 'metrics' => $metrics,
        ];
    }
}
