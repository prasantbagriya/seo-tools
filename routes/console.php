<?php

use App\Console\Commands\ScheduleKeywordRankChecks;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('seo:about', function () {
    $this->info('SEO Toolkit — Laravel 13 technical site auditor.');
})->purpose('Show SEO Toolkit information');

Schedule::command('seo:check-ranks')->dailyAt('02:00')->withoutOverlapping();
