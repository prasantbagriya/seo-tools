<?php

namespace Tests\Feature;

use App\Models\KeywordTarget;
use App\Models\SearchConsoleImport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeywordTrackerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_keyword_can_be_added_with_location_and_device_settings(): void
    {
        $response = $this->post(route('keywords.store'), [
            'keyword' => 'best seo tools',
            'target_url' => 'https://www.example.com/blog',
            'location_code' => 2356,
            'language_code' => 'en',
            'device' => 'mobile',
        ]);

        $response->assertRedirect(route('keywords.index'));
        $this->assertDatabaseHas('keyword_targets', [
            'keyword' => 'best seo tools',
            'target_domain' => 'example.com',
            'location_name' => 'India',
            'location_code' => 2356,
            'device' => 'mobile',
        ]);
    }

    public function test_rank_check_uses_search_console_data_without_paid_credentials(): void
    {
        $keyword = KeywordTarget::create([
            'keyword' => 'best seo tools',
            'target_url' => 'https://example.com/',
            'target_domain' => 'example.com',
            'location_name' => 'India',
            'location_code' => 2356,
            'language_code' => 'en',
            'device' => 'desktop',
            'status' => 'active',
        ]);

        SearchConsoleImport::create([
            'file_name' => 'queries.csv',
            'rows_count' => 1,
            'total_clicks' => 12,
            'total_impressions' => 200,
            'average_ctr' => 6,
            'average_position' => 8.4,
            'rows' => [['query' => 'best seo tools', 'clicks' => 12, 'impressions' => 200, 'ctr' => 6, 'position' => 8.4]],
        ]);

        config(['seo.dataforseo_login' => null, 'seo.dataforseo_password' => null]);

        $this->post(route('keywords.check', $keyword))->assertRedirect();

        $this->assertDatabaseHas('rank_snapshots', [
            'keyword_target_id' => $keyword->id,
            'position' => 8,
            'provider' => 'google_search_console_import',
            'serp_feature' => 'search_console_average_position',
        ]);
    }

    public function test_tracker_page_renders_empty_state(): void
    {
        $this->get(route('keywords.index'))
            ->assertOk()
            ->assertSee('Tracked keywords')
            ->assertSee('No tracked keywords yet');
    }
}
