<?php

namespace Tests\Unit;

use App\Services\PageSpeedService;
use RuntimeException;
use Tests\TestCase;

class PageSpeedServiceTest extends TestCase
{
    public function test_page_speed_rejects_local_targets(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Only public HTTP(S) URLs are supported.');

        app(PageSpeedService::class)->analyze('http://localhost/admin', 'mobile');
    }

    public function test_page_speed_rejects_non_standard_ports(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Only standard HTTP and HTTPS ports are supported.');

        app(PageSpeedService::class)->analyze('https://example.com:8443/', 'mobile');
    }
}
