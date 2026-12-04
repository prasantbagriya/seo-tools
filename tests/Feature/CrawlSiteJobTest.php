<?php

namespace Tests\Feature;

use App\Jobs\CrawlSiteJob;
use App\Models\SiteCrawl;
use App\Services\DomainCrawler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrawlSiteJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_persists_crawl_results_and_marks_run_complete(): void
    {
        $crawl = SiteCrawl::create([
            'start_url' => 'https://example.com',
            'host' => 'example.com',
            'status' => 'queued',
        ]);

        $result = [
            'start_url' => 'https://example.com',
            'host' => 'example.com',
            'pages' => [],
            'pages_crawled' => 1,
            'broken_links' => 0,
            'missing_titles' => 0,
            'missing_descriptions' => 0,
            'summary' => ['total_issues' => 0],
        ];

        $crawler = $this->mock(DomainCrawler::class);
        $crawler->shouldReceive('crawl')->once()->with('https://example.com')->andReturn($result);

        (new CrawlSiteJob($crawl))->handle($crawler);

        $this->assertDatabaseHas('site_crawls', [
            'id' => $crawl->id,
            'status' => 'completed',
            'pages_crawled' => 1,
            'broken_links' => 0,
        ]);
    }
}
