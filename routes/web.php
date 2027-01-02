<?php

declare(strict_types=1);

use App\Http\Controllers\Front\AppManifestController;
use App\Http\Controllers\Front\ArchiveController;
use App\Http\Controllers\Front\EventController;
use App\Http\Controllers\Front\GalleryController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\LiveController;
use App\Http\Controllers\Front\PageController;
use App\Http\Controllers\Front\PushController;
use App\Http\Controllers\Front\ReporterController;
use App\Http\Controllers\Front\RobotsController;
use App\Http\Controllers\Front\SearchController;
use App\Http\Controllers\Front\SitemapController;
use App\Http\Controllers\Front\TagController;
use App\Http\Controllers\Front\ViewController;
use App\Http\Controllers\InstallController;
use App\Http\Middleware\EnsureNotInstalled;
use App\Http\Middleware\SetAdminLocale;
use Illuminate\Support\Facades\Route;

// Readers' pages: no session and no cookie, so Cloudflare can keep them.
Route::middleware('public')->group(function () {
    Route::post('v/{news}', ViewController::class)->whereNumber('news')->middleware('throttle:60,1')->name('news.view');

    Route::controller(PushController::class)->middleware(['feature:webpush', 'throttle:20,1'])->group(function () {
        Route::post('push/subscriptions', 'store')->name('push.store');
        Route::delete('push/subscriptions', 'destroy')->name('push.destroy');
    });

    Route::get('admin.webmanifest', [AppManifestController::class, 'manifest'])->name('app.manifest');
    Route::get('app-icon-{size}.png', [AppManifestController::class, 'icon'])->whereIn('size', ['180', '192', '512'])->name('app.icon');

    Route::get('/', HomeController::class)->name('home');
    Route::get('search', SearchController::class)->middleware('throttle:30,1')->name('search');
    Route::get('robots.txt', RobotsController::class)->name('robots');

    Route::controller(SitemapController::class)->group(function () {
        Route::get('sitemap.xml', 'index')->name('sitemap');
        Route::get('sitemap-pages.xml', 'pages')->name('sitemap.pages');
        Route::get('sitemap-{month}.xml', 'month')->where('month', '\d{4}-\d{2}')->name('sitemap.month');
        Route::get('news-sitemap.xml', 'news')->name('sitemap.news');
    });

    Route::controller(ArchiveController::class)->group(function () {
        Route::get('archive', 'index')->name('archive');
        Route::get('archive/{date}', 'show')->where('date', '\d{4}-\d{2}-\d{2}')->name('archive.date');
    });

    Route::get('live/{news}', LiveController::class)->whereNumber('news')->middleware('feature:live')->name('live');

    foreach (['videos' => ['video', 'video'], 'photos' => ['photo', 'photos']] as $address => [$type, $feature]) {
        Route::controller(GalleryController::class)->middleware("feature:{$feature}")->group(function () use ($address, $type) {
            Route::get($address, 'index')->defaults('type', $type)->name($address);
            Route::get("{$address}/{slug}", 'show')->defaults('type', $type)->name("{$address}.show");
        });
    }

    Route::get('tag/{slug}', TagController::class)->name('tag');

    Route::controller(ReporterController::class)->group(function () {
        Route::get('reporters', 'index')->middleware('feature:reporters_page')->name('reporters');
        Route::get('reporter/{reporter}/{slug?}', 'show')->whereNumber('reporter')->name('reporter');
    });

    Route::get('event/{slug}', EventController::class)->middleware('feature:events')->name('event');
    Route::get('page/{slug}', PageController::class)->name('page');
});

// Everything below needs a session.
Route::middleware('web')->group(function () {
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
});
