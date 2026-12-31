<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->applyHostingDrivers();
    }

    public function boot(): void
    {
        // Surface N+1 queries during development without breaking live sites.
        Model::preventLazyLoading(! $this->app->isProduction());
    }

    private function applyHostingDrivers(): void
    {
        config([
            'cache.default' => config('pressmedia.drivers.cache'),
            'session.driver' => config('pressmedia.drivers.session'),
            'queue.default' => config('pressmedia.drivers.queue'),
            'scout.driver' => config('pressmedia.drivers.search'),
        ]);
    }
}
