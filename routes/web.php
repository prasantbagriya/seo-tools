<?php

use App\\Http\\Controllers\\DashboardController;
use App\\Http\\Controllers\\PageSpeedController;
use App\\Http\\Controllers\\SearchConsoleImportController;
use App\\Http\\Controllers\\SiteAuditController;
use App\\Http\\Controllers\\SiteCrawlController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::post('/audits', [SiteAuditController::class, 'store'])->middleware('throttle:5,1')->name('audits.store');
Route::get('/audits/{auditReport}', [SiteAuditController::class, 'show'])->name('audits.show');
Route::post('/crawls', [SiteCrawlController::class, 'store'])->middleware('throttle:2,1')->name('crawls.store');
Route::get('/crawls/{siteCrawl}', [SiteCrawlController::class, 'show'])->name('crawls.show');
Route::post('/pagespeed', [PageSpeedController::class, 'store'])->middleware('throttle:2,1')->name('pagespeed.store');
Route::get('/pagespeed/{pageSpeedReport}', [PageSpeedController::class, 'show'])->name('pagespeed.show');
Route::post('/search-console/imports', [SearchConsoleImportController::class, 'store'])->middleware('throttle:5,1')->name('search-console.store');
Route::get('/search-console/imports/{searchConsoleImport}', [SearchConsoleImportController::class, 'show'])->name('search-console.show');
