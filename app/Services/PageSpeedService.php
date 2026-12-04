<?php

namespace App\Services;

use GuzzleHttp\Client;
use RuntimeException;

class PageSpeedService
{
    public function analyze(string $url, string $strategy): array
    {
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
}
