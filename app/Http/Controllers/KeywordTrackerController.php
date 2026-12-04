<?php

namespace App\Http\Controllers;

use App\Models\KeywordTarget;
use App\Services\SerpRankProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class KeywordTrackerController
{
    public function index(): View
    {
        $keywords = KeywordTarget::query()->with(['latestSnapshot'])->latest()->paginate(30);
        return view('keywords.index', compact('keywords'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'keyword' => ['required', 'string', 'max:255'],
            'target_url' => ['required', 'url', 'max:2048'],
            'location_code' => ['required', 'integer', 'min:1'],
            'language_code' => ['required', 'regex:/^[a-z]{2}$/'],
            'device' => ['required', 'in:desktop,mobile'],
        ]);
        $host = strtolower((string) parse_url($data['target_url'], PHP_URL_HOST));
        if (! $host || ! preg_match('/^[a-z0-9.-]+$/', $host)) {
            return back()->withErrors(['target_url' => 'Enter a valid public website URL.'])->withInput();
        }
        $data['target_domain'] = preg_replace('/^www\./', '', $host);
        $data['location_name'] = [2356 => 'India', 2840 => 'United States', 2826 => 'United Kingdom', 2276 => 'Germany'][$data['location_code']] ?? 'Custom location';
        $data['keyword'] = trim($data['keyword']);
        KeywordTarget::create($data);
        return redirect()->route('keywords.index')->with('success', 'Keyword added to rank tracking.');
    }

    public function check(KeywordTarget $keyword, SerpRankProvider $provider): RedirectResponse
    {
        try {
            $result = $provider->check($keyword->keyword, $keyword->target_domain, $keyword->location_code, $keyword->language_code, $keyword->device);
            $keyword->snapshots()->create($result + ['provider' => $result['provider'] ?? 'unknown', 'checked_at' => now()]);
            $message = ($result['provider'] ?? '') === 'google_search_console_import'\n                ? 'Google Search Console average position saved: '.$result['position'].'. This is not a live SERP rank.'\n                : ($result['position'] ? 'Live SERP rank updated: position '.$result['position'].'.' : 'Keyword checked. Your domain was not found in the first 100 organic results.');\n            return back()->with('success', $message);
        } catch (Throwable $exception) {
            report($exception);
            return back()->withErrors(['provider' => $exception->getMessage()]);
        }
    }

    public function destroy(KeywordTarget $keyword): RedirectResponse
    {
        $keyword->delete();
        return back()->with('success', 'Keyword removed from tracking.');
    }
}
