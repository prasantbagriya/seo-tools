<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiteAuditController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::post('/audits', [SiteAuditController::class, 'store'])->middleware('throttle:5,1')->name('audits.store');
Route::get('/audits/{auditReport}', [SiteAuditController::class, 'show'])->name('audits.show');
