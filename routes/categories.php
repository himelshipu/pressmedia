<?php

declare(strict_types=1);

use App\Http\Controllers\Front\CategoryController;
use App\Http\Controllers\Front\NewsController;
use App\Http\Requests\Admin\CategoryRequest;
use Illuminate\Support\Facades\Route;

Route::middleware('public')->group(function () {
    // These start with a variable segment, so they must not shadow /admin.
    Route::get('{category}/news/{news}/{slug?}', [NewsController::class, 'show'])->whereNumber('news')->name('news.show');

    // A fallback is matched after every other route, including modules'. Reserved
    // words are left alone, so an unknown address there stays a plain 404.
    Route::get('{category}', CategoryController::class)
        ->where('category', '(?!(?:'.implode('|', CategoryRequest::RESERVED).')$)[^/]+')
        ->fallback()
        ->name('category');
});
