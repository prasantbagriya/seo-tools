<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SerpRankProvider
{
    public function check(string $keyword, string $domain, int $locationCode, string $languageCode, string $device): array
    {
        $login = config('seo.dataforseo_login');
        $password = config('seo.dataforseo_password');
        if (! $login || ! $password) {
            throw new RuntimeException('Rank tracking provider is not configured. Add DATAFORSEO_LOGIN and DATAFORSEO_PASSWORD to .env.');
        }

        $response = Http::withBasicAuth($login, $password)
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.dataforseo.com/v3/serp/google/organic/live/advanced', [[
                'keyword' => $keyword,
                'location_code' => $locationCode,
                'language_code' => $languageCode,
                'device' => $device,
                'os' => $device === 'mobile' ? 'android' : 'windows',
                'depth' => 100,
            ]]);

        if (! $response->successful()) {
            throw new RuntimeException('SERP provider request failed (HTTP '.$response->status().'). Check your provider account and API quota.');
        }

        $payload = $response->json();
        $task = data_get($payload, 'tasks.0');
        if ((int) data_get($task, 'status_code', 0) !== 20000) {
            throw new RuntimeException((string) data_get($task, 'status_message', 'SERP provider returned an unknown error.'));
        }

        $items = data_get($task, 'result.0.items', []);
        foreach ($items as $item) {
            if (($item['type'] ?? '') !== 'organic' || empty($item['url'])) {
                continue;
            }
            $host = parse_url($item['url'], PHP_URL_HOST);
            if ($host && ($host === $domain || str_ends_with($host, '.'.$domain))) {
                return [
                    'position' => isset($item['rank_group']) ? (int) $item['rank_group'] : null,
                    'found_url' => $item['url'],
                    'serp_feature' => 'organic',
                ];
            }
        }

        return ['position' => null, 'found_url' => null, 'serp_feature' => null];
    }
}
