<?php

declare(strict_types=1);

use App\Enums\HostingMode;

// An unknown or missing value falls back to the mode with no extra services.
$mode = HostingMode::tryFrom((string) env('APP_HOSTING')) ?? HostingMode::Shared;

return [

    'version' => '1.0.0',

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

    /*
    |--------------------------------------------------------------------------
    | Uploads
    |--------------------------------------------------------------------------
    |
    | Largest picture accepted. PHP's upload_max_filesize and post_max_size
    | must be at least as large.
    |
    */

    'uploads' => [
        'max_kilobytes' => 5120,
    ],

    /*
    |--------------------------------------------------------------------------
    | Caching
    |--------------------------------------------------------------------------
    |
    | "seconds" is how long the app keeps lists it built; publishing clears them
    | at once. "edge_seconds" is how long Cloudflare may keep a page. Without
    | Cloudflare credentials nothing is purged.
    |
    */

    /*
    | Where views are gathered: "redis" holds them and writes every five
    | minutes, "database" writes at once. Follows the cache driver.
    */
    'views' => [
        'buffer' => $mode->drivers(['cache' => env('CACHE_STORE')])['cache'] === 'redis' ? 'redis' : 'database',
    ],

    'cache' => [
        'seconds' => 300,
        'edge_seconds' => (int) (env('EDGE_CACHE_SECONDS') ?: 300),
    ],

    'cloudflare' => [
        'token' => env('CLOUDFLARE_API_TOKEN'),
        'zone' => env('CLOUDFLARE_ZONE_ID'),
    ],

    // Where DemoSeeder looks for pictures.
    'demo_images' => storage_path('app/demo-images'),

    /*
    |--------------------------------------------------------------------------
    | Installer lock
    |--------------------------------------------------------------------------
    |
    | Written when installation finishes. While it exists /install stays closed.
    |
    */

    'install_lock' => storage_path('app/private/installed.lock'),

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    |
    | Every optional feature and whether a new site starts with it.
    |
    */

    'features' => [
        'photocard' => false,
        'events' => false,
        'live' => false,
        'webpush' => false,
        'video' => false,
        'photos' => false,
        'reporters_page' => true,
        'prayer_time' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Web Push
    |--------------------------------------------------------------------------
    |
    | Push services that browsers use. A subscription elsewhere is refused.
    |
    */

    // Password of the demo Admin that DemoSeeder makes on a developer's machine.
    'demo' => [
        'admin_password' => env('DEMO_ADMIN_PASSWORD'),
    ],

    'push' => [
        'hosts' => [
            'fcm.googleapis.com',
            'android.googleapis.com',
            'push.services.mozilla.com',
            'push.apple.com',
            'notify.windows.com',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Prayer times
    |--------------------------------------------------------------------------
    |
    | Cities the newsroom may choose, as latitude and longitude.
    |
    */

    'prayer' => [
        'cities' => [
            'dhaka' => [23.8103, 90.4125],
            'chattogram' => [22.3569, 91.7832],
            'rajshahi' => [24.3745, 88.6042],
            'khulna' => [22.8456, 89.5403],
            'barishal' => [22.7010, 90.3535],
            'sylhet' => [24.8949, 91.8687],
            'rangpur' => [25.7439, 89.2752],
            'mymensingh' => [24.7471, 90.4203],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Known settings
    |--------------------------------------------------------------------------
    |
    | "system" settings are managed by the service provider only. "rules"
    | validate values given to `php artisan site:set`.
    |
    */

    'settings' => [
        'site_name' => ['system' => false, 'rules' => ['required', 'string', 'max:100']],
        'tagline' => ['system' => false, 'rules' => ['nullable', 'string', 'max:150']],
        'editor_name' => ['system' => false, 'rules' => ['nullable', 'string', 'max:100']],
        'publisher_name' => ['system' => false, 'rules' => ['nullable', 'string', 'max:100']],
        'contact_address' => ['system' => false, 'rules' => ['nullable', 'string', 'max:255']],
        'contact_phone' => ['system' => false, 'rules' => ['nullable', 'string', 'max:100']],
        // A picture on the public disk; without one the site name is written out.
        'logo' => ['system' => false, 'rules' => ['nullable', 'string', 'max:255']],
        'facebook_url' => ['system' => false, 'rules' => ['nullable', 'url', 'max:255']],
        'youtube_url' => ['system' => false, 'rules' => ['nullable', 'url', 'max:255']],
        'x_url' => ['system' => false, 'rules' => ['nullable', 'url', 'max:255']],
        'instagram_url' => ['system' => false, 'rules' => ['nullable', 'url', 'max:255']],
        'favicon' => ['system' => false, 'rules' => ['nullable', 'string', 'max:255']],
        'prayer_city' => ['system' => false, 'rules' => ['nullable', 'in:dhaka,chattogram,rajshahi,khulna,barishal,sylhet,rangpur,mymensingh']],
        'footer_text' => ['system' => false, 'rules' => ['nullable', 'string', 'max:500']],
        // Arranged on the Settings page; empty means every category.
        'menu' => ['system' => false, 'default' => [], 'rules' => ['present', 'array']],
        'home_layout' => ['system' => true, 'default' => 'classic', 'rules' => ['required', 'in:classic,magazine,modern']],
        'header_style' => ['system' => true, 'default' => 'default', 'rules' => ['required', 'in:default,centered']],
        'theme_color' => ['system' => true, 'default' => '#0b4f6c', 'rules' => ['required', 'hex_color']],
        'features' => ['system' => true, 'default' => [], 'rules' => ['present', 'array']],
        'package_expires_at' => ['system' => true, 'rules' => ['nullable', 'date']],
        'user_limit' => ['system' => true, 'rules' => ['nullable', 'integer', 'min:1']],
        'installed_at' => ['system' => true, 'rules' => ['required', 'date']],
    ],

];
