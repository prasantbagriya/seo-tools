<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SerpRankProvider
{
    public function __construct(private SearchConsoleRankProvider $searchConsole) {}

    public function check(string $keyword, string $domain, int $locationCode, string $languageCode, string $device): array
    {
        $login = config('seo.dataforseo_login');
        $password = config('seo.dataforseo_password');

        // Paid live SERP lookup is optional. The default no-key mode uses
        // first-party Search Console query data instead.
        if (! $login || ! $password) {
            return $this->searchConsole->check($keyword, $domain);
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
            throw new RuntimeException('Live SERP request failed (HTTP '.$response->status().'). Check the optional DataForSEO account and API quota.');
        }

        $payload = $response->json();
        $task = data_get($payload, 'tasks.0');
        if ((int) data_get($task, 'status_code', 0) !== 20000) {
            throw new RuntimeException((string) data_get($task, 'status_message', 'Live SERP provider returned an unknown error.'));
        }

        foreach (data_get($task, 'result.0.items', []) as $item) {
            if (($item['type'] ?? '') !== 'organic' || empty($item['url'])) {
                continue;
            }
            $host = strtolower((string) parse_url($item['url'], PHP_URL_HOST));
            $target = strtolower(preg_replace('/^www\./', '', $domain));
            $host = preg_replace('/^www\./', '', $host);
            if ($host && ($host === $target || str_ends_with($host, '.'.$target))) {
                return [
                    'position' => isset($item['rank_group']) ? (int) $item['rank_group'] : null,
                    'found_url' => $item['url'],
                    'serp_feature' => 'organic',
                    'provider' => 'dataforseo_live',
                ];
            }
        }

        return ['position' => null, 'found_url' => null, 'serp_feature' => null, 'provider' => 'dataforseo_live'];
    }
}
