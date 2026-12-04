<?php

namespace Tests\Feature;

use App\Models\KeywordTarget;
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

    public function test_tracker_page_renders_empty_state(): void
    {
        $this->get(route('keywords.index'))
            ->assertOk()
            ->assertSee('Tracked keywords')
            ->assertSee('No tracked keywords yet');
    }
}
