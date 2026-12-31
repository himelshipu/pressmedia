<?php

declare(strict_types=1);

use App\Http\Controllers\Front\ArchiveController;
use App\Http\Controllers\Front\EventController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\PageController;
use App\Http\Controllers\Front\ReporterController;
use App\Http\Controllers\Front\TagController;
use App\Http\Controllers\InstallController;
use App\Http\Middleware\EnsureNotInstalled;
use App\Http\Middleware\SetAdminLocale;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::controller(ArchiveController::class)->group(function () {
    Route::get('archive', 'index')->name('archive');
    Route::get('archive/{date}', 'show')->where('date', '\d{4}-\d{2}-\d{2}')->name('archive.date');
});

Route::get('tag/{slug}', TagController::class)->name('tag');

Route::controller(ReporterController::class)->group(function () {
    Route::get('reporters', 'index')->middleware('feature:reporters_page')->name('reporters');
    Route::get('reporter/{reporter}/{slug?}', 'show')->whereNumber('reporter')->name('reporter');
});

Route::get('event/{slug}', EventController::class)->middleware('feature:events')->name('event');
Route::get('page/{slug}', PageController::class)->name('page');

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
