<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_is_available(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SEO Dashboard');
        $response->assertSee('Run a website audit');
    }
}
