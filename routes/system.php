<?php

declare(strict_types=1);

use App\Http\Controllers\System\DashboardController;
use App\Http\Controllers\System\ImpersonationController;
use App\Http\Controllers\System\MaintenanceController;
use App\Http\Controllers\System\SettingsController;
use Illuminate\Support\Facades\Route;

// Everything here is served under /admin/system. Outsiders always get a 404.

// Reached while signed in as someone else, so it cannot require a Superadmin.
Route::post('leave', [ImpersonationController::class, 'destroy'])
    ->middleware('impersonating')
    ->name('system.leave');

Route::middleware(['superadmin', 'staff'])->group(function () {
    Route::get('/', DashboardController::class)->name('system.dashboard');
    Route::put('settings', SettingsController::class)->name('system.settings');
    Route::post('update', [MaintenanceController::class, 'update'])->name('system.update');
    Route::post('clear-cache', [MaintenanceController::class, 'clearCache'])->name('system.clear-cache');
    Route::post('login-as/{user}', [ImpersonationController::class, 'store'])->name('system.login-as');
});

// Swallows every other path and method, so a wrong verb never answers 405.
// The guard is here too, so that outsiders get its 404 ahead of the CSRF check.
Route::any('{path?}', fn () => abort(404))->where('path', '.*')->middleware('superadmin');
