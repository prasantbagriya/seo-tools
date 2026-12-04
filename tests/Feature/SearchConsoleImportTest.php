<?php

namespace Tests\Feature;

use App\Models\SearchConsoleImport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SearchConsoleImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_search_console_queries_csv_can_be_imported_and_viewed(): void
    {
        $csv = UploadedFile::fake()->createWithContent(
            'search-performance.csv',
            "Top queries,Clicks,Impressions,CTR,Position\nlaravel seo,12,100,12%,3.5\nseo audit,8,200,4%,8.0\n"
        );

        $response = $this->post(route('search-console.store'), ['csv' => $csv]);

        $import = SearchConsoleImport::firstOrFail();
        $response->assertRedirect(route('search-console.show', $import));
        $this->assertSame(20, $import->total_clicks);
        $this->assertSame(300, $import->total_impressions);
        $this->assertEqualsWithDelta(6.6667, (float) $import->average_ctr, 0.0001);
        $this->assertEquals(6.5, (float) $import->average_position);
        $this->assertCount(2, $import->rows);

        $this->get(route('search-console.show', $import))
            ->assertOk()
            ->assertSee('laravel seo')
            ->assertSee('seo audit');
    }

    public function test_search_console_import_rejects_csv_without_required_columns(): void
    {
        $csv = UploadedFile::fake()->createWithContent('bad.csv', "Keyword,Volume\nexample,100\n");

        $this->from('/')->post(route('search-console.store'), ['csv' => $csv])
            ->assertRedirect('/')
            ->assertSessionHasErrors('csv');

        $this->assertDatabaseCount('search_console_imports', 0);
    }
}
