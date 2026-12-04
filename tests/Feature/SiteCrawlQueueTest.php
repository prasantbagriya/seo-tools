<?php

namespace Tests\Feature;

use App\Jobs\CrawlSiteJob;
use App\Models\SiteCrawl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SiteCrawlQueueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_domain_crawl_is_queued_and_report_page_is_available(): void
    {
        Queue::fake();

        $response = $this->post(route('crawls.store'), [
            'url' => 'https://example.com',
        ]);

        $crawl = SiteCrawl::query()->firstOrFail();

        $response->assertRedirect(route('crawls.show', $crawl));
        $this->assertSame('queued', $crawl->status);
        Queue::assertPushed(CrawlSiteJob::class, fn (CrawlSiteJob $job) => $job->crawl->is($crawl));

        $this->get(route('crawls.show', $crawl))
            ->assertOk()
            ->assertSee('Crawl queued');
    }

    public function test_crawl_url_must_be_a_valid_url(): void
    {
        $response = $this->from('/')->post(route('crawls.store'), [
            'url' => 'not-a-url',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors('url');
        $this->assertDatabaseCount('site_crawls', 0);
    }
}
