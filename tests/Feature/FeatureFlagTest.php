<?php

declare(strict_types=1);

use App\Support\Features;
use App\Support\Modules\ModuleLoader;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Tests\Fixtures\Modules\Sample\SampleServiceProvider;

beforeEach(function () {
    Route::middleware(['web', 'feature:events'])->get('/_feature-test', fn () => 'open');
});

it('returns 404 while a feature is off and opens when it is on', function () {
    $this->get('/_feature-test')->assertNotFound();

    app(Features::class)->set('events', true);
    $this->get('/_feature-test')->assertOk();

    app(Features::class)->set('events', false);
    $this->get('/_feature-test')->assertNotFound();
});

it('starts with only the reporters page on', function () {
    expect(array_keys(array_filter(app(Features::class)->all())))->toBe(['reporters_page']);
});

it('treats unknown features as off and refuses to set them', function () {
    expect(feature('nonsense'))->toBeFalse();

    app(Features::class)->set('nonsense', true);
})->throws(InvalidArgumentException::class);

it('has a @feature directive', function () {
    $template = "@feature('photocard') yes @else no @endfeature";

    expect(trim(Blade::render($template)))->toBe('no');

    app(Features::class)->set('photocard', true);
    expect(trim(Blade::render($template)))->toBe('yes');
});

it('finds module providers by folder name', function () {
    expect(ModuleLoader::providers(base_path('tests/Fixtures/Modules'), 'Tests\\Fixtures\\Modules'))
        ->toBe([SampleServiceProvider::class]);
});

it('registers nothing for a module whose feature is off', function () {
    app()->register(SampleServiceProvider::class);

    $this->get('/sample-module')->assertNotFound();
});

it('loads routes and views of a module whose feature is on', function () {
    app(Features::class)->set('video', true);
    app()->register(SampleServiceProvider::class);

    $this->get('/sample-module')->assertOk()->assertSee('sample module');
});
