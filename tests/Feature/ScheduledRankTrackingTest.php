<?php

namespace Tests\Feature;

use App\Jobs\CheckKeywordRankJob;
use App\Models\KeywordTarget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ScheduledRankTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_rank_command_queues_only_active_keywords(): void
    {
        KeywordTarget::create([
            'keyword' => 'seo agency sikar', 'target_url' => 'https://example.com',
            'target_domain' => 'example.com', 'location_name' => 'India',
            'location_code' => 2356, 'language_code' => 'en', 'device' => 'desktop', 'status' => 'active',
        ]);
        KeywordTarget::create([
            'keyword' => 'seo tools', 'target_url' => 'https://example.org',
            'target_domain' => 'example.org', 'location_name' => 'India',
            'location_code' => 2356, 'language_code' => 'en', 'device' => 'mobile', 'status' => 'paused',
        ]);

        config(['seo.dataforseo_login' => 'test-login', 'seo.dataforseo_password' => 'test-password']);
        Queue::fake();
        $this->artisan('seo:check-ranks')->assertExitCode(0);
        Queue::assertPushed(CheckKeywordRankJob::class, 1);
    }
}
