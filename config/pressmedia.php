<?php

declare(strict_types=1);

use App\Enums\HostingMode;

// An unknown or missing value falls back to the mode with no extra services.
$mode = HostingMode::tryFrom((string) env('APP_HOSTING')) ?? HostingMode::Shared;

return [

    /*
    |--------------------------------------------------------------------------
    | Hosting mode
    |--------------------------------------------------------------------------
    |
    | "shared" or "vps", taken from APP_HOSTING.
    |
    */

    'hosting' => $mode->value,

    /*
    |--------------------------------------------------------------------------
    | Drivers
    |--------------------------------------------------------------------------
    |
    | Chosen by the hosting mode. Set any of these env variables to override a
    | single driver. AppServiceProvider applies them to the framework config.
    |
    */

    'drivers' => $mode->drivers([
        'cache' => env('CACHE_STORE'),
        'session' => env('SESSION_DRIVER'),
        'queue' => env('QUEUE_CONNECTION'),
        'search' => env('SCOUT_DRIVER'),
    ]),

];
