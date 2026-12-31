<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\Auth\PasswordResetController;
use App\Http\Controllers\Admin\Auth\SessionController;
use App\Http\Controllers\Admin\DashboardController;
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
    Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
});
