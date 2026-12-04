<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_is_available(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SEO Dashboard');
        $response->assertSee('Run a website audit');
    }
}
