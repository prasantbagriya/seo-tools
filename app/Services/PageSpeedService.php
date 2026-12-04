<?php

namespace App\Services;

use GuzzleHttp\Client;
use RuntimeException;

class PageSpeedService
{
    public function analyze(string $url, string $strategy): array
    {
        $this->assertPublicUrl($url);
        $key = config('seotoolkit.providers.pagespeed_api_key');
        if (! $key) throw new RuntimeException('Configure PAGESPEED_API_KEY before running a PageSpeed test.');

        $client = new Client(['timeout' => 90, 'connect_timeout' => 10, 'verify' => true]);
        $query = http_build_query(['url' => $url, 'strategy' => strtoupper($strategy), 'key' => $key]);
        foreach (['PERFORMANCE', 'ACCESSIBILITY', 'BEST_PRACTICES', 'SEO'] as $category) {
            $query .= '&category='.$category;
        }

        $response = $client->get('https://www.googleapis.com/pagespeedonline/v5/runPagespeed?'.$query, ['http_errors' => false]);
        if ($response->getStatusCode() !== 200) {
            throw new RuntimeException('PageSpeed Insights returned HTTP '.$response->getStatusCode().'. Check your API key and Google API quota.');
        }

        $data = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        $categories = data_get($data, 'lighthouseResult.categories', []);
        $audits = data_get($data, 'lighthouseResult.audits', []);
        $score = fn (string $key) => isset($categories[$key]['score']) ? (int) round($categories[$key]['score'] * 100) : null;
        $metric = fn (string $key) => data_get($audits, $key.'.displayValue');

        return [
            'performance' => $score('performance'),
            'accessibility' => $score('accessibility'),
            'best_practices' => $score('best-practices'),
            'seo' => $score('seo'),
            'metrics' => [
                'first_contentful_paint' => $metric('first-contentful-paint'),
                'largest_contentful_paint' => $metric('largest-contentful-paint'),
                'cumulative_layout_shift' => $metric('cumulative-layout-shift'),
                'speed_index' => $metric('speed-index'),
                'total_blocking_time' => $metric('total-blocking-time'),
                'time_to_interactive' => $metric('interactive'),
            ],
            'field_data' => data_get($data, 'loadingExperience.metrics', []),
        ];
    }

    private function assertPublicUrl(string $url): void
    {
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        if (! in_array($scheme, ['http', 'https'], true) || $host === '' || $host === 'localhost' || str_ends_with($host, '.localhost') || isset($parts['user']) || isset($parts['pass'])) {
            throw new RuntimeException('Only public HTTP(S) URLs are supported.');
        }

        if (isset($parts['port']) && (int) $parts['port'] !== ($scheme === 'https' ? 443 : 80)) {
            throw new RuntimeException('Only standard HTTP and HTTPS ports are supported.');
        }

        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : array_values(array_filter(array_map(
            fn ($record) => $record['ip'] ?? $record['ipv6'] ?? null,
            dns_get_record($host, DNS_A | DNS_AAAA) ?: [],
        )));
        if ($ips === []) throw new RuntimeException('The target host could not be resolved.');
        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                throw new RuntimeException('Private or reserved network targets are not allowed.');
            }
        }
    }
}
