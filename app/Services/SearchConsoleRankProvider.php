<?php

namespace App\Services;

use App\Models\SearchConsoleImport;
use RuntimeException;

class SearchConsoleRankProvider
{
    /**
     * Use first-party Google Search Console query data when a live SERP API is
     * not configured. This is an observed average position, not a live rank.
     */
    public function check(string $keyword, string $domain): array
    {
        $imports = SearchConsoleImport::query()->latest()->limit(20)->get();

        foreach ($imports as $import) {
            foreach (($import->rows ?? []) as $row) {
                if (mb_strtolower(trim((string) ($row['query'] ?? ''))) !== mb_strtolower(trim($keyword))) {
                    continue;
                }

                return [
                    'position' => max(1, (int) round((float) ($row['position'] ?? 0))),
                    'found_url' => null,
                    'serp_feature' => 'search_console_average_position',
                    'provider' => 'google_search_console_import',
                ];
            }
        }

        throw new RuntimeException(
            'No matching query was found in your imported Google Search Console data. Import a Queries CSV for this website first. Search Console provides average position, not a live location/device-specific SERP rank.'
        );
    }
}
