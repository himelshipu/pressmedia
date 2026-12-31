<?php

declare(strict_types=1);

use App\Support\Features;
use App\Support\Settings;

if (! function_exists('setting')) {
    /**
     * Read one site setting.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, $default);
    }
}

if (! function_exists('feature')) {
    /**
     * Is an optional feature switched on for this site?
     */
    function feature(string $name): bool
    {
        return app(Features::class)->enabled($name);
    }
}

if (! function_exists('site_name')) {
    function site_name(): string
    {
        $name = setting('site_name');

        return is_string($name) && $name !== '' ? $name : (string) config('app.name');
    }
}
