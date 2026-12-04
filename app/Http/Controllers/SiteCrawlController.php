<?php

namespace App\Http\Controllers;

use App\Models\SiteCrawl;
use App\Services\DomainCrawler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteCrawlController
{
    public function store(Request $request, DomainCrawler $crawler): RedirectResponse
    {
        $data = $request->validate(['url' => ['required', 'url', 'max:2048']]);
        try {
            $result = $crawler->crawl($data['url']);
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->withErrors(['url' => 'Crawl could not start. Use a publicly accessible HTTP(S) website.']);
        }

        $crawl = SiteCrawl::create([
            'start_url' => $result['start_url'], 'host' => $result['host'],
            'status' => 'completed', 'pages_crawled' => $result['pages_crawled'],
            'broken_links' => $result['broken_links'], 'missing_titles' => $result['missing_titles'],
            'missing_descriptions' => $result['missing_descriptions'], 'results' => $result,
        ]);

        return redirect()->route('crawls.show', $crawl)->with('success', 'Domain crawl completed.');
    }

    public function show(SiteCrawl $siteCrawl): View
    {
        return view('crawls.show', ['crawl' => $siteCrawl]);
    }
}
