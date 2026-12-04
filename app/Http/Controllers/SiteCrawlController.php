<?php

namespace App\Http\Controllers;

use App\Jobs\CrawlSiteJob;
use App\Models\SiteCrawl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteCrawlController
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['url' => ['required', 'url', 'max:2048']]);
        $crawl = SiteCrawl::create([
            'start_url' => $data['url'],
            'host' => strtolower((string) parse_url($data['url'], PHP_URL_HOST)),
            'status' => 'queued',
        ]);

        CrawlSiteJob::dispatch($crawl);

        return redirect()->route('crawls.show', $crawl)->with('success', 'Domain crawl queued. The report will update after the worker completes.');
    }

    public function show(SiteCrawl $siteCrawl): View
    {
        return view('crawls.show', ['crawl' => $siteCrawl]);
    }
}
