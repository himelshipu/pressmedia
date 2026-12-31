<?php

declare(strict_types=1);

namespace App\Providers;

use App\Auth\StaffUserProvider;
use App\Enums\Permission;
use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\SpecialEvent;
use App\Models\User;
use App\Support\AdminMenu;
use App\Support\Modules\ModuleLoader;
use App\Support\Settings;
use App\View\Composers\SiteChrome;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->applyHostingDrivers();

        // Scoped, so queue workers reload settings between jobs.
        $this->app->scoped(Settings::class);
        $this->app->singleton(AdminMenu::class);

        foreach (ModuleLoader::providers(app_path('Modules'), 'App\\Modules') as $provider) {
            $this->app->register($provider);
        }
    }

    public function boot(): void
    {
        // Surface N+1 queries during development without breaking live sites.
        Model::preventLazyLoading(! $this->app->isProduction());

        Auth::provider('staff', fn (Application $app, array $config) => new StaffUserProvider(
            $app->make('hash'),
            $config['model'],
        ));

        $this->registerGates();

        Route::model('event', SpecialEvent::class);
        Route::model('section', HomeSection::class);
        Route::model('placement', HomePlacement::class);

        View::composer('components.layouts.site', SiteChrome::class);

        Blade::if('feature', fn (string $name) => feature($name));

        Password::defaults(fn () => Password::min(8)->letters()->numbers());
    }

    private function registerGates(): void
    {
        // Returning null (not false) leaves the decision to the gate or policy.
        Gate::before(fn (User $user) => $user->isSuperadmin() ? true : null);

        foreach (Permission::cases() as $permission) {
            Gate::define($permission->value, fn (User $user) => in_array($user->role, $permission->roles(), true));
        }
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
