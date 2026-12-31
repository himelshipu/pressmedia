<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Enums\SectionType;
use App\Models\Category;
use App\Models\HomeSection;
use App\Models\User;
use Database\Seeders\DefaultCategoriesSeeder;
use Database\Seeders\DefaultHomeSectionsSeeder;

function installData(array $changes = []): array
{
    return [
        'site_name' => 'দৈনিক নমুনা',
        'superadmin_name' => 'Provider',
        'superadmin_email' => 'root@provider.test',
        'superadmin_password' => 'provider-pass-1',
        'superadmin_password_confirmation' => 'provider-pass-1',
        'admin_name' => 'Owner',
        'admin_email' => 'owner@paper.test',
        'admin_password' => 'owner-pass-1',
        'admin_password_confirmation' => 'owner-pass-1',
        ...$changes,
    ];
}

function expectInstalledSite(): void
{
    $roles = User::query()->withoutGlobalScopes()->pluck('role', 'email')->all();

    expect($roles)->toBe(['root@provider.test' => Role::Superadmin, 'owner@paper.test' => Role::Admin])
        ->and(Category::query()->count())->toBe(9)
        ->and(setting('site_name'))->toBe('দৈনিক নমুনা')
        ->and(setting('installed_at'))->not->toBeNull()
        ->and(is_file(config('pressmedia.install_lock')))->toBeTrue();
}

describe('browser wizard', function () {
    it('installs the site and then closes for good', function () {
        $this->get('/install')->assertOk()->assertSee('Set up your news site');

        $this->post('/install', installData())->assertRedirect(route('login'));

        expectInstalledSite();
        $this->get('/install')->assertNotFound();
        $this->post('/install', installData())->assertNotFound();
    });

    it('stays closed if the lock file is lost', function () {
        User::factory()->superadmin()->create();

        $this->get('/install')->assertNotFound();
    });

    it('stays closed while the lock file exists, even with an empty database', function () {
        file_put_contents(config('pressmedia.install_lock'), 'x');

        $this->get('/install')->assertNotFound();
    });

    it('validates the input', function (array $changes, string $field) {
        $this->post('/install', installData($changes))->assertSessionHasErrors($field);

        expect(User::query()->withoutGlobalScopes()->count())->toBe(0);
    })->with([
        [['site_name' => ''], 'site_name'],
        [['admin_email' => 'root@provider.test'], 'admin_email'],
        [['admin_password_confirmation' => 'different-1'], 'admin_password'],
        [['superadmin_password' => 'short', 'superadmin_password_confirmation' => 'short'], 'superadmin_password'],
    ]);
});

describe('site:install', function () {
    it('installs by asking for each value, once', function () {
        $this->artisan('site:install')
            ->expectsQuestion('Site name', 'দৈনিক নমুনা')
            ->expectsQuestion('Superadmin name', 'Provider')
            ->expectsQuestion('Superadmin email', 'root@provider.test')
            ->expectsQuestion('Superadmin password', 'provider-pass-1')
            ->expectsQuestion('Admin name', 'Owner')
            ->expectsQuestion('Admin email', 'owner@paper.test')
            ->expectsQuestion('Admin password', 'owner-pass-1')
            ->assertSuccessful();

        expectInstalledSite();
        $this->artisan('site:install')->assertFailed();
    });

    it('stops on invalid input', function () {
        $this->artisan('site:install', [
            '--site-name' => 'x', '--superadmin-name' => 'a', '--superadmin-email' => 'bad',
            '--superadmin-password' => 'provider-pass-1', '--admin-name' => 'b',
            '--admin-email' => 'owner@paper.test', '--admin-password' => 'owner-pass-1',
        ])->assertFailed();

        expect(User::query()->withoutGlobalScopes()->count())->toBe(0);
    });
});

describe('site:set', function () {
    it('changes a setting and a feature', function () {
        $this->artisan('site:set home_layout magazine')->assertSuccessful();
        $this->artisan('site:set user_limit 7')->assertSuccessful();
        $this->artisan('site:set features.events on')->assertSuccessful();

        expect(setting('home_layout'))->toBe('magazine')
            ->and(setting('user_limit'))->toBe(7)
            ->and(feature('events'))->toBeTrue();
    });

    it('rejects bad keys and values', function (string $command) {
        $this->artisan($command)->assertFailed();
    })->with([
        'site:set home_layout newspaper',
        'site:set theme_color red',
        'site:set nonsense 1',
        'site:set installed_at 2020-01-01',
        'site:set features.nonsense on',
        'site:set features.events maybe',
    ]);
});

it('gives a new site its default homepage, once', function () {
    $this->seed(DefaultCategoriesSeeder::class);
    $this->seed(DefaultHomeSectionsSeeder::class);
    $this->seed(DefaultHomeSectionsSeeder::class);

    expect(HomeSection::query()->count())->toBe(11)
        ->and(HomeSection::query()->orderBy('sort_order')->first()->type)->toBe(SectionType::Breaking);
});
