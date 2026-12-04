<?php

namespace Tests\Feature;

use App\Models\SeoResearchReport;
use App\Models\User;
use App\Services\DataForSeoResearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoResearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_keyword_magic_report_is_saved_from_provider_response(): void
    {
        $this->mock(DataForSeoResearchService::class, function ($mock) {
            $mock->shouldReceive('keywordIdeas')->once()->andReturn([
                'items' => [['keyword' => 'best coaching in sikar', 'keyword_info' => ['search_volume' => 900]]],
                'summary' => [], 'cost' => 0.01, 'provider' => 'DataForSEO',
            ]);
        });

        $response = $this->post(route('research.keywords'), [
            'keyword' => 'coaching sikar', 'mode' => 'suggestions',
            'location_code' => 2356, 'language_code' => 'en',
        ]);

        $report = SeoResearchReport::firstOrFail();
        $response->assertRedirect(route('research.show', $report));
        $this->assertSame('keyword_magic', $report->type);
        $this->get(route('research.show', $report))->assertOk()->assertSee('best coaching in sikar');
    }

    public function test_competitor_report_is_saved(): void
    {
        $this->mock(DataForSeoResearchService::class, function ($mock) {
            $mock->shouldReceive('domainIntersection')->once()->andReturn([
                'items' => [], 'summary' => [], 'cost' => 0.01, 'provider' => 'DataForSEO',
            ]);
        });

        $this->post(route('research.competitor'), [
            'target' => 'example.com', 'competitor' => 'rival.com',
            'location_code' => 2356, 'language_code' => 'en',
        ])->assertRedirect();

        $this->assertDatabaseHas('seo_research_reports', ['type' => 'competitor_gap', 'target' => 'example.com']);
    }
}
