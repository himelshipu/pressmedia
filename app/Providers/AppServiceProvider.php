<?php

declare(strict_types=1);

namespace App\Providers;

use App\Auth\StaffUserProvider;
use App\Enums\Permission;
use App\Models\Ad;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\Media;
use App\Models\News;
use App\Models\Page;
use App\Models\Reporter;
use App\Models\SpecialEvent;
use App\Models\Tag;
use App\Models\User;
use App\Support\AdBoard;
use App\Support\AdminMenu;
use App\Support\ContentCache;
use App\Support\Modules\ModuleLoader;
use App\Support\Settings;
use App\Support\Views\DatabaseViewCounter;
use App\Support\Views\RedisViewCounter;
use App\Support\Views\ViewCounter;
use App\View\Composers\AdminShell;
use App\View\Composers\SiteChrome;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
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
        $this->app->scoped(AdBoard::class);
        $this->app->bind(ViewCounter::class, fn () => config('pressmedia.views.buffer') === 'redis'
            ? new RedisViewCounter()
            : new DatabaseViewCounter());

        foreach (ModuleLoader::providers(app_path('Modules'), 'App\\Modules') as $provider) {
            $this->app->register($provider);
        }
    }

    public function boot(): void
    {
        // Surface N+1 queries during development without breaking live sites.
        Model::preventLazyLoading(! $this->app->isProduction());

        // Push services want to know whom to contact; the site's address will do.
        if (! config('webpush.vapid.subject')) {
            config(['webpush.vapid.subject' => config('app.url')]);
        }

        Auth::provider('staff', fn (Application $app, array $config) => new StaffUserProvider(
            $app->make('hash'),
            $config['model'],
        ));

        $this->registerGates();

        Route::model('event', SpecialEvent::class);
        Route::model('section', HomeSection::class);
        Route::model('placement', HomePlacement::class);

        View::composer('components.layouts.site', SiteChrome::class);
        View::composer('components.admin.layout', AdminShell::class);

        $this->flushContentWhenModelsChange();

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

    /**
     * Changes that have no event of their own (a renamed category, a new page).
     */
    private function flushContentWhenModelsChange(): void
    {
        $flush = fn () => $this->app->make(ContentCache::class)->flush();

        foreach ([Ad::class, News::class, Category::class, Reporter::class, Page::class, SpecialEvent::class, Gallery::class, Tag::class, Media::class, HomeSection::class, HomePlacement::class] as $model) {
            Event::listen(["eloquent.saved: {$model}", "eloquent.deleted: {$model}"], $flush);
        }
    }

    private function applyHostingDrivers(): void
    {
        config([
            'cache.default' => config('pressmedia.drivers.cache'),
            'session.driver' => config('pressmedia.drivers.session'),
            'queue.default' => config('pressmedia.drivers.queue'),
            'scout.driver' => config('pressmedia.drivers.search'),
            // Sending to a search server must not slow down saving.
            'scout.queue' => config('pressmedia.drivers.search') === 'meilisearch',
        ]);
    }
}
