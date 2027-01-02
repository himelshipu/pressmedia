<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\Auth\PasswordResetController;
use App\Http\Controllers\Admin\Auth\SessionController;
use App\Http\Controllers\Admin\BreakingPushController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\LiveUpdateController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\NewsPreviewController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PhotocardController;
use App\Http\Controllers\Admin\ReporterController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SpecialEventController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Category;
use App\Models\Media;
use App\Models\News;
use App\Models\Reporter;
use App\Models\SpecialEvent;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Everything here is served under /admin with the English locale.

// There is deliberately no registration route: accounts are created by staff.
Route::middleware('guest')->group(function () {
    Route::get('login', [SessionController::class, 'create'])->name('login');
    Route::post('login', [SessionController::class, 'store'])->name('login.store');

    Route::controller(PasswordResetController::class)->group(function () {
        Route::get('forgot-password', 'request')->name('password.request');
        Route::post('forgot-password', 'email')->middleware('throttle:5,1')->name('password.email');
        Route::get('reset-password/{token}', 'edit')->name('password.reset');
        Route::post('reset-password', 'update')->middleware('throttle:5,1')->name('password.update');
    });
});

Route::middleware('staff')->group(function () {
    Route::get('/', DashboardController::class)->name('admin.dashboard');
    Route::post('push/breaking/{news}', BreakingPushController::class)->whereNumber('news')
        ->middleware(['feature:webpush', 'can:push.send', 'throttle:6,1'])->name('admin.push.breaking');
    Route::post('logout', [SessionController::class, 'destroy'])->name('logout');

    Route::name('admin.')->group(function () {
        Route::middleware('can:manage,'.Category::class)->group(function () {
            Route::post('categories/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');
            Route::resource('categories', CategoryController::class)->except('show');
            Route::resource('tags', TagController::class)->only(['index', 'store', 'update', 'destroy']);
        });

        Route::resource('reporters', ReporterController::class)->except('show')
            ->middleware('can:manage,'.Reporter::class);

        // NewsRequest authorises saving and publishing.
        Route::controller(NewsController::class)->group(function () {
            Route::get('news', 'index')->middleware('can:viewAny,'.News::class)->name('news.index');
            Route::get('quick-post', 'quick')->middleware('can:create,'.News::class)->name('quick-post');
            Route::post('quick-post', 'storeQuick')->name('quick-post.store');
            Route::get('news-suggestions', 'suggest')->middleware('can:news.write')->name('news.suggest');
            Route::get('news/create', 'create')->middleware('can:create,'.News::class)->name('news.create');
            Route::post('news', 'store')->name('news.store');
            Route::get('news/{news}/edit', 'edit')->middleware('can:update,news')->name('news.edit');
            Route::put('news/{news}', 'update')->name('news.update');
            Route::delete('news/{news}', 'destroy')->middleware('can:delete,news')->name('news.destroy');
            Route::post('news/{news}/restore', 'restore')->withTrashed()->middleware('can:delete,news')->name('news.restore');
            Route::delete('news/{news}/forever', 'forceDestroy')->withTrashed()->middleware('can:delete,news')->name('news.force-destroy');
        });

        Route::get('live', [LiveUpdateController::class, 'stories'])->middleware(['feature:live', 'can:live-updates.create'])->name('live.index');

        Route::controller(LiveUpdateController::class)->middleware(['feature:live', 'can:live-updates.create'])->prefix('news/{news}/live')->name('news.live')->group(function () {
            Route::get('/', 'index');
            Route::post('/', 'store')->name('.store');
            Route::delete('{update}', 'destroy')->whereNumber('update')->name('.destroy');
        });

        Route::controller(PhotocardController::class)->middleware(['feature:photocard', 'can:photocards.create'])->prefix('photocards')->name('photocards.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('{news}/create', 'create')->name('create');
            Route::post('{news}', 'store')->name('store');
            Route::delete('{photocard}', 'destroy')->name('destroy');
        });

        // The controller hides each type while its feature is off.
        Route::controller(GalleryController::class)->middleware('can:news.write')->prefix('galleries')->name('galleries.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{gallery}/edit', 'edit')->name('edit');
            Route::put('{gallery}', 'update')->name('update');
            Route::delete('{gallery}', 'destroy')->middleware('can:news.delete')->name('destroy');
        });

        Route::controller(MediaController::class)->middleware('can:upload,'.Media::class)->group(function () {
            Route::get('media', 'index')->name('media.index');
            Route::post('media', 'store')->name('media.store');
            Route::patch('media/{media}', 'update')->name('media.update');
        });

        Route::resource('events', SpecialEventController::class)->except('show')
            ->middleware(['feature:events', 'can:manage,'.SpecialEvent::class]);

        // UserRequest authorises creating and updating.
        Route::controller(UserController::class)->group(function () {
            Route::get('users', 'index')->middleware('can:viewAny,'.User::class)->name('users.index');
            Route::get('users/create', 'create')->middleware('can:create,'.User::class)->name('users.create');
            Route::post('users', 'store')->name('users.store');
            Route::get('users/{user}/edit', 'edit')->middleware('can:update,user')->name('users.edit');
            Route::put('users/{user}', 'update')->name('users.update');
        });

        Route::get('analytics', AnalyticsController::class)->middleware('can:analytics.view')->name('analytics');

        Route::resource('ads', AdController::class)->except('show')->middleware('can:ads.manage');

        Route::controller(SettingsController::class)->middleware('can:settings.manage')->group(function () {
            Route::get('settings', 'edit')->name('settings.edit');
            Route::put('settings', 'update')->name('settings.update');
        });

        Route::resource('pages', PageController::class)->except('show')->middleware('can:settings.manage');

        Route::controller(HomepageController::class)->middleware('can:homepage.manage')->prefix('homepage')->name('homepage.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('reorder', 'reorder')->name('reorder');
            Route::put('layout', 'save')->name('save');
            Route::get('create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{section}/edit', 'edit')->name('edit');
            Route::put('{section}', 'update')->name('update');
            Route::delete('{section}', 'destroy')->name('destroy');
            Route::delete('pins/{placement}', 'unpin')->name('unpin');
        });

        // The page as readers would see it, from what is in the form now; nothing is saved.
        Route::match(['post', 'put'], 'news-preview/{news?}', NewsPreviewController::class)->middleware('can:news.write')->name('news.preview');

        // Anyone who writes news may look up existing tags.
        Route::get('tag-suggestions', [TagController::class, 'suggest'])->middleware('can:news.write')->name('tags.suggest');
    });
});
