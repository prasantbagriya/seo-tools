<?php

namespace App\Http\Controllers;

use App\Jobs\CrawlWebsiteJob;
use App\Models\CrawlRun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CrawlController
{
    public function store(Request $request): RedirectResponse
    {
        $validated=$request->validate(['domain'=>['required','url','max:2048']]);
        $host=parse_url($validated['domain'],PHP_URL_HOST);
        $crawl=CrawlRun::create(['domain'=>rtrim($validated['domain'],'/'),'status'=>'queued']);
        CrawlWebsiteJob::dispatch($crawl);

        return redirect()->route('crawls.show',$crawl)->with('success',"Crawl queued for {$host}.");
    }

    public function show(CrawlRun $crawlRun): View
    {
        return view('crawls.show',['crawl'=>$crawlRun->load('pages')]);
    }
}
