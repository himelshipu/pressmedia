<?php

declare(strict_types=1);

use App\Models\User;
use App\Support\AdminMenu;
use App\Support\Features;
use Illuminate\Support\Facades\Route;

/**
 * Stand in for pages that later tasks add, so the whole menu can be checked.
 */
function registerMenuRoutes(): void
{
    foreach (['news.index', 'photocards.index', 'homepage.index', 'categories.index', 'events.index',
        'reporters.index', 'analytics', 'ads.index', 'users.index', 'pages.index', 'settings.edit'] as $name) {
        Route::get('/_menu/'.$name, fn () => '')->name('admin.'.$name);
    }

    Route::getRoutes()->refreshNameLookups();
}

/**
 * @return list<string>
 */
function menuFor(User $user): array
{
    return array_map(
        fn (array $item) => str_replace('admin.menu.', '', $item['label']),
        app(AdminMenu::class)->for($user),
    );
}

it('opens the dashboard for every role', function (string $state) {
    $this->actingAs(User::factory()->{$state}()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee('Dashboard');
})->with(['superadmin', 'admin', 'onlineHead']);

it('opens the dashboard for a sub-editor', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertOk();
});

it('never mentions the superadmin to anyone else', function (string $state) {
    User::factory()->superadmin()->create(['name' => 'Hidden Provider', 'email' => 'root@provider.test']);

    $this->actingAs(User::factory()->{$state}()->create())
        ->get('/admin')
        ->assertOk()
        ->assertDontSee('Hidden Provider')
        ->assertDontSee('root@provider.test')
        ->assertDontSee('superadmin', false)
        ->assertDontSee('Superadmin');
})->with(['admin', 'onlineHead']);

it('shows each role only its own menu', function () {
    registerMenuRoutes();

    expect(menuFor(User::factory()->make()))->toBe(['dashboard', 'news'])
        ->and(menuFor(User::factory()->onlineHead()->make()))
        ->toBe(['dashboard', 'news', 'homepage', 'categories', 'reporters', 'analytics', 'users'])
        ->and(menuFor(User::factory()->admin()->make()))
        ->toBe(['dashboard', 'news', 'homepage', 'categories', 'reporters', 'analytics', 'ads', 'users', 'pages', 'settings']);
});

it('adds feature entries only when the feature is on', function () {
    registerMenuRoutes();
    app(Features::class)->set('events', true);
    app(Features::class)->set('photocard', true);

    expect(menuFor(User::factory()->admin()->make()))->toContain('events', 'photocards');
});

it('hides entries whose page does not exist', function () {
    app(AdminMenu::class)->add(['label' => 'admin.menu.missing', 'route' => 'admin.missing', 'icon' => 'home']);

    expect(menuFor(User::factory()->admin()->make()))->not->toContain('missing');
});
