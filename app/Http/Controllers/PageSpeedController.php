<?php

namespace App\Http\Controllers;

use App\Models\PageSpeedReport;
use App\Services\PageSpeedService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PageSpeedController
{
    public function store(Request $request, PageSpeedService $service): RedirectResponse
    {
        $data = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
            'strategy' => ['required', 'in:mobile,desktop'],
        ]);

        if (! in_array(strtolower((string) parse_url($data['url'], PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return back()->withInput()->withErrors(['url' => 'Only public HTTP(S) URLs are supported.']);
        }

        try {
            $result = $service->analyze($data['url'], $data['strategy']);
        } catch (Throwable $exception) {
            report($exception);
            return back()->withInput()->withErrors(['url' => $exception->getMessage()]);
        }

        $report = PageSpeedReport::create([
            'url' => $data['url'],
            'strategy' => $data['strategy'],
            'performance' => $result['performance'],
            'accessibility' => $result['accessibility'],
            'best_practices' => $result['best_practices'],
            'seo' => $result['seo'],
            'metrics' => $result['metrics'],
            'field_data' => $result['field_data'],
        ]);

        return redirect()->route('pagespeed.show', $report)->with('success', 'PageSpeed report created.');
    }

    public function show(PageSpeedReport $pageSpeedReport): View
    {
        return view('pagespeed.show', ['report' => $pageSpeedReport]);
    }
}
