<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::view('/', 'front.coming-soon')->name('home');

// Design and font check pages, never registered on a live site.
if (app()->environment('local', 'testing')) {
    Route::view('/dev/preview', 'front.dev.preview')->name('dev.preview');

    Route::get('/dev/preview/admin', function () {
        app()->setLocale('en');

        return view('admin.dev.preview');
    })->name('dev.preview.admin');
}
