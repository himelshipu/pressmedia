<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\SettingsChanged;
use Illuminate\Support\Facades\Artisan;

/**
 * Module routes depend on feature flags, so a cached route list goes stale.
 */
class ClearRouteCacheOnFeatureChange
{
    public function handle(SettingsChanged $event): void
    {
        if ($event->key === 'features' && app()->routesAreCached()) {
            Artisan::call('route:clear');
        }
    }
}
