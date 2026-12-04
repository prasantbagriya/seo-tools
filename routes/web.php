<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageSpeedController;
use App\Http\Controllers\KeywordTrackerController;
use App\Http\Controllers\SearchConsoleImportController;
use App\Http\Controllers\SeoResearchController;
use App\Http\Controllers\SiteAuditController;
use App\Http\Controllers\SiteCrawlController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/audits', [SiteAuditController::class, 'store'])->middleware('throttle:5,1')->name('audits.store');
    Route::get('/audits/{auditReport}', [SiteAuditController::class, 'show'])->name('audits.show');
    Route::post('/crawls', [SiteCrawlController::class, 'store'])->middleware('throttle:2,1')->name('crawls.store');
    Route::get('/crawls/{siteCrawl}', [SiteCrawlController::class, 'show'])->name('crawls.show');
    Route::post('/pagespeed', [PageSpeedController::class, 'store'])->middleware('throttle:2,1')->name('pagespeed.store');
    Route::get('/pagespeed/{pageSpeedReport}', [PageSpeedController::class, 'show'])->name('pagespeed.show');
    Route::post('/search-console/imports', [SearchConsoleImportController::class, 'store'])->middleware('throttle:5,1')->name('search-console.store');
    Route::get('/search-console/imports/{searchConsoleImport}', [SearchConsoleImportController::class, 'show'])->name('search-console.show');

    Route::get('/keywords', [KeywordTrackerController::class, 'index'])->name('keywords.index');
    Route::post('/keywords', [KeywordTrackerController::class, 'store'])->middleware('throttle:20,1')->name('keywords.store');
    Route::post('/keywords/{keyword}/check', [KeywordTrackerController::class, 'check'])->middleware('throttle:10,1')->name('keywords.check');
    Route::delete('/keywords/{keyword}', [KeywordTrackerController::class, 'destroy'])->name('keywords.destroy');

    Route::prefix('research')->name('research.')->group(function () {
        Route::get('/', [SeoResearchController::class, 'index'])->name('index');
        Route::post('/keywords', [SeoResearchController::class, 'keywords'])->middleware('throttle:10,1')->name('keywords');
        Route::post('/competitor', [SeoResearchController::class, 'competitor'])->middleware('throttle:10,1')->name('competitor');
        Route::post('/backlinks', [SeoResearchController::class, 'backlinks'])->middleware('throttle:5,1')->name('backlinks');
        Route::get('/reports/{report}', [SeoResearchController::class, 'show'])->name('show');
    });
});
