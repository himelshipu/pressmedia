<?php

declare(strict_types=1);

use App\Events\SettingsChanged;
use App\Models\Setting;
use App\Support\Settings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;

it('returns the given default, then the configured one', function () {
    expect(setting('missing', 'fallback'))->toBe('fallback')
        ->and(setting('home_layout'))->toBe('classic')
        ->and(setting('missing'))->toBeNull();
});

it('writes and reads values of any JSON type', function (mixed $value) {
    app(Settings::class)->set('site_name', $value);

    expect(setting('site_name'))->toBe($value);
})->with([['বাংলা নাম'], [25], [true], [['a' => 1]]]);

it('announces a change and reads the new value at once', function () {
    app(Settings::class)->set('site_name', 'Old');
    expect(setting('site_name'))->toBe('Old');

    app(Settings::class)->set('site_name', 'New');
    expect(setting('site_name'))->toBe('New');

    Event::fake([SettingsChanged::class]);
    app(Settings::class)->set('site_name', 'Newer');
    Event::assertDispatched(fn (SettingsChanged $event) => $event->key === 'site_name');
});

it('serves repeated reads from the cache', function () {
    app(Settings::class)->set('site_name', 'Cached');
    setting('site_name');

    app()->forgetScopedInstances();
    DB::enableQueryLog();

    expect(setting('site_name'))->toBe('Cached')
        ->and(DB::getQueryLog())->toBeEmpty();
});

it('keeps system settings away from the admin panel', function () {
    app(Settings::class)->set('site_name', 'Daily');
    app(Settings::class)->set('user_limit', 5);

    expect(Setting::query()->find('user_limit')?->is_system)->toBeTrue()
        ->and(app(Settings::class)->forAdmin())->toBe(['site_name' => 'Daily']);
});

it('falls back to defaults when the table does not exist yet', function () {
    Schema::drop('settings');

    expect(setting('home_layout'))->toBe('classic');
});

it('paints the theme colour as the brand variable', function () {
    app(Settings::class)->set('theme_color', '#aa1122');

    $this->get('/')->assertSee(':root { --brand: #aa1122; }', false);
});
