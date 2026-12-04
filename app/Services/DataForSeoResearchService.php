<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class DataForSeoResearchService
{
    private function request(string $endpoint, array $payload): array
    {
        $login = config('seo.dataforseo_login');
        $password = config('seo.dataforseo_password');
        if (! $login || ! $password) {
            throw new RuntimeException('DataForSEO is not configured. Add DATAFORSEO_LOGIN and DATAFORSEO_PASSWORD to .env.');
        }
        $response = Http::withBasicAuth($login, $password)->acceptJson()->timeout(60)
            ->post('https://api.dataforseo.com/v3/'.$endpoint, [$payload]);
        if (! $response->successful()) {
            throw new RuntimeException('DataForSEO request failed with HTTP '.$response->status().'.');
        }
        $body = $response->json();
        $task = data_get($body, 'tasks.0');
        if ((int) data_get($task, 'status_code', 0) !== 20000) {
            throw new RuntimeException((string) data_get($task, 'status_message', data_get($body, 'status_message', 'Data provider returned an error.')));
        }
        return [
            'items' => data_get($task, 'result.0.items', data_get($task, 'result.0', [])),
            'summary' => data_get($task, 'result.0', []),
            'cost' => data_get($task, 'cost', data_get($body, 'cost')),
            'provider' => 'DataForSEO',
        ];
    }

    public function keywordIdeas(string $keyword, int $locationCode, string $languageCode, string $mode = 'suggestions'): array
    {
        $endpoint = $mode === 'ideas' ? 'dataforseo_labs/google/keyword_ideas/live' : 'dataforseo_labs/google/keyword_suggestions/live';
        $payload = ['location_code' => $locationCode, 'language_code' => $languageCode, 'limit' => 100, 'include_seed_keyword' => true];
        if ($mode === 'ideas') { $payload['keywords'] = [$keyword]; } else { $payload['keyword'] = $keyword; }
        return $this->request($endpoint, $payload);
    }

    public function domainIntersection(string $domain, string $competitor, int $locationCode, string $languageCode): array
    {
        return $this->request('dataforseo_labs/google/domain_intersection/live', [
            'target1' => $domain, 'target2' => $competitor, 'location_code' => $locationCode,
            'language_code' => $languageCode, 'intersections' => true, 'item_types' => ['organic'], 'limit' => 100,
        ]);
    }

    public function backlinkSummary(string $domain): array
    {
        return $this->request('backlinks/summary/live', ['target' => $domain, 'include_subdomains' => true, 'backlinks_status_type' => 'all', 'internal_list_limit' => 20]);
    }

    public function backlinks(string $domain): array
    {
        return $this->request('backlinks/backlinks/live', ['target' => $domain, 'mode' => 'as_is', 'limit' => 100, 'order_by' => ['rank,desc']]);
    }
}
