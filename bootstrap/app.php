<?php

declare(strict_types=1);

use App\Http\Middleware\CacheAtEdge;
use App\Http\Middleware\EnsureFeatureIsEnabled;
use App\Http\Middleware\EnsureImpersonating;
use App\Http\Middleware\EnsureSuperadmin;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SetAdminLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::group([], __DIR__.'/../routes/web.php');

            Route::middleware(['web', SetAdminLocale::class])
                ->prefix('admin')
                ->group(__DIR__.'/../routes/admin.php');

            Route::middleware(['web', SetAdminLocale::class])
                ->prefix('admin/system')
                ->group(__DIR__.'/../routes/system.php');

            // Category addresses are a single segment, so they are matched last.
            Route::group([], __DIR__.'/../routes/categories.php');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Readers: nothing that starts a session or sets a cookie.
        $middleware->group('public', [SubstituteBindings::class, CacheAtEdge::class]);

        // A signed-in, still-active member of staff.
        $middleware->group('staff', ['auth', EnsureUserIsActive::class, AuthenticateSession::class]);

        $middleware->alias([
            'feature' => EnsureFeatureIsEnabled::class,
            'superadmin' => EnsureSuperadmin::class,
            'impersonating' => EnsureImpersonating::class,
        ]);

        // Decide "does this exist?" before the CSRF check, which would answer
        // 419 and give the hidden routes away.
        $middleware->appendToPriorityList(StartSession::class, EnsureSuperadmin::class);
        $middleware->appendToPriorityList(EnsureSuperadmin::class, EnsureImpersonating::class);
        $middleware->appendToPriorityList(EnsureImpersonating::class, PreventRequestForgery::class);

        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
