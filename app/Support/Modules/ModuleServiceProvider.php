<?php

declare(strict_types=1);

namespace App\Support\Modules;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use ReflectionClass;

/**
 * Base class for a large optional feature in app/Modules/<Name>/.
 *
 * Migrations always load, so every site has the same database. Routes, views
 * and anything in bootModule() load only while the feature is switched on.
 * A module may contain routes.php, resources/views/ and database/migrations/.
 */
abstract class ModuleServiceProvider extends ServiceProvider
{
    /**
     * The feature flag that switches this module on.
     */
    abstract public function feature(): string;

    final public function boot(): void
    {
        $directory = $this->directory();

        if (is_dir($directory.'/database/migrations')) {
            $this->loadMigrationsFrom($directory.'/database/migrations');
        }

        if (! feature($this->feature())) {
            return;
        }

        if (is_file($directory.'/routes.php') && ! $this->app->routesAreCached()) {
            Route::middleware(['web', 'feature:'.$this->feature()])->group($directory.'/routes.php');
        }

        if (is_dir($directory.'/resources/views')) {
            $this->loadViewsFrom($directory.'/resources/views', Str::kebab(basename($directory)));
        }

        $this->bootModule();
    }

    /**
     * Register menu entries, listeners and the like.
     */
    protected function bootModule(): void
    {
    }

    private function directory(): string
    {
        return dirname((string) (new ReflectionClass($this))->getFileName());
    }
}
