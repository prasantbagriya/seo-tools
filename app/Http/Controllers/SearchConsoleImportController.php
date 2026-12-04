<?php

namespace App\\Http\\Controllers;

use App\\Models\\SearchConsoleImport;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Str;
use Illuminate\\View\\View;
use RuntimeException;
use Throwable;

class SearchConsoleImportController
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        try {
            $rows = $this->parseCsv($validated['csv']->getRealPath());
        } catch (Throwable $exception) {
            return back()->withInput()->withErrors(['csv' => $exception->getMessage()]);
        }

        if ($rows === []) {
            return back()->withErrors(['csv' => 'No valid query rows were found in this CSV.']);
        }

        $clicks = array_sum(array_column($rows, 'clicks'));
        $impressions = array_sum(array_column($rows, 'impressions'));
        $weightedPosition = array_sum(array_map(fn ($row) => $row['position'] * $row['impressions'], $rows));
        $ctr = $impressions > 0 ? ($clicks / $impressions) * 100 : 0;
        $position = $impressions > 0 ? $weightedPosition / $impressions : 0;

        $import = SearchConsoleImport::create([
            'file_name' => Str::limit($validated['csv']->getClientOriginalName(), 255, ''),
            'rows_count' => count($rows),
            'total_clicks' => $clicks,
            'total_impressions' => $impressions,
            'average_ctr' => $ctr,
            'average_position' => $position,
            'rows' => $rows,
        ]);

        return redirect()->route('search-console.show', $import)->with('success', 'Search Console CSV imported successfully.');
    }

    public function show(SearchConsoleImport $searchConsoleImport): View
    {
        return view('search-console.show', ['import' => $searchConsoleImport]);
    }

    private function parseCsv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('The uploaded CSV could not be read.');
        }

        try {
            $headers = fgetcsv($handle);
            if (! is_array($headers)) {
                throw new RuntimeException('The CSV is empty or has no header row.');
            }

            $headers = array_map(fn ($value) => Str::lower(trim(preg_replace('/^\\xEF\\xBB\\xBF/', '', (string) $value))), $headers);
            $aliases = [
                'query' => ['query', 'top queries', 'top query'],
                'clicks' => ['clicks'],
                'impressions' => ['impressions'],
                'ctr' => ['ctr', 'click through rate'],
                'position' => ['position', 'average position'],
            ];
            $indexes = [];
            foreach ($aliases as $key => $names) {
                foreach ($headers as $index => $header) {
                    if (in_array($header, $names, true)) {
                        $indexes[$key] = $index;
                        break;
                    }
                }
            }

            foreach (['query', 'clicks', 'impressions', 'position'] as $required) {
                if (! array_key_exists($required, $indexes)) {
                    throw new RuntimeException('Required CSV columns: Query, Clicks, Impressions and Position. Export the Queries report from Google Search Console.');
                }
            }

            $rows = [];
            while (($record = fgetcsv($handle)) !== false) {
                $query = trim((string) ($record[$indexes['query']] ?? ''));
                if ($query === '') {
                    continue;
                }

                $clicks = $this->number($record[$indexes['clicks']] ?? null);
                $impressions = $this->number($record[$indexes['impressions']] ?? null);
                $position = $this->number($record[$indexes['position']] ?? null);
                if ($clicks === null || $impressions === null || $position === null || $clicks < 0 || $impressions < 0 || $position < 0) {
                    continue;
                }

                $rows[] = [
                    'query' => Str::limit($query, 500, ''),
                    'clicks' => (int) $clicks,
                    'impressions' => (int) $impressions,
                    'ctr' => $impressions > 0 ? round(($clicks / $impressions) * 100, 2) : 0,
                    'position' => round($position, 2),
                ];
                if (count($rows) >= 5000) {
                    break;
                }
            }

            return $rows;
        } finally {
            fclose($handle);
        }
    }

    private function number(mixed $value): ?float
    {
        $normalized = str_replace([',', '%', ' '], '', trim((string) $value));
        return $normalized !== '' && is_numeric($normalized) ? (float) $normalized : null;
    }
}
