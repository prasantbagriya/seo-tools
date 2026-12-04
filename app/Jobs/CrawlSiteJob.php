<?php

namespace App\Jobs;

use App\Models\SiteCrawl;
use App\Services\DomainCrawler;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class CrawlSiteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 900;

    public function __construct(public SiteCrawl $crawl) {}

    public function handle(DomainCrawler $crawler): void
    {
        $this->crawl->update(['status' => 'running', 'started_at' => now(), 'error' => null]);
        $result = $crawler->crawl($this->crawl->start_url);

        $this->crawl->update([
            'host' => $result['host'],
            'status' => 'completed',
            'pages_crawled' => $result['pages_crawled'],
            'broken_links' => $result['broken_links'],
            'missing_titles' => $result['missing_titles'],
            'missing_descriptions' => $result['missing_descriptions'],
            'results' => $result,
            'completed_at' => now(),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        $this->crawl->update([
            'status' => 'failed',
            'error' => 'The crawl failed. Check the application logs and retry.',
            'completed_at' => now(),
        ]);
        report($exception);
    }
}
