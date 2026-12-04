<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('seo:about', function () {
    $this->info('SEO Toolkit — Laravel 13 technical site auditor.');
})->purpose('Show SEO Toolkit information');
