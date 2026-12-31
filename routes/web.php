<?php

declare(strict_types=1);

use App\Http\Controllers\InstallController;
use App\Http\Middleware\EnsureNotInstalled;
use App\Http\Middleware\SetAdminLocale;
use Illuminate\Support\Facades\Route;

Route::view('/', 'front.coming-soon')->name('home');

// One-time setup. Closed for good once the site is installed.
Route::controller(InstallController::class)
    ->middleware([SetAdminLocale::class, EnsureNotInstalled::class])
    ->group(function () {
        Route::get('install', 'create')->name('install');
        Route::post('install', 'store')->middleware('throttle:5,1')->name('install.store');
    });

// Design and font check pages, never registered on a live site.
if (app()->environment('local', 'testing')) {
    Route::view('/dev/preview', 'front.dev.preview')->name('dev.preview');

    Route::get('/dev/preview/admin', function () {
        app()->setLocale('en');

        return view('admin.dev.preview');
    })->name('dev.preview.admin');
}
