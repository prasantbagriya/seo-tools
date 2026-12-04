<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_dashboard_is_available(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SEO Dashboard');
        $response->assertSee('Run a website audit');
    }
}
