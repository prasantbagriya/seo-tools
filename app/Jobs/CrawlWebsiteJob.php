<?php

namespace App\Jobs;

use App\Models\CrawlRun;
use App\Services\DomainCrawler;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class CrawlWebsiteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 900;

    public function __construct(public CrawlRun $crawlRun) {}

    public function handle(DomainCrawler $crawler): void
    {
        $crawler->crawl($this->crawlRun);
    }

    public function failed(Throwable $exception): void
    {
        $this->crawlRun->update(['status'=>'failed','error'=>'The crawl could not be completed. Check the application logs.','completed_at'=>now()]);
        report($exception);
    }
}
