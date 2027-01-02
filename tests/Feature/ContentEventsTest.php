<?php

declare(strict_types=1);

use App\Events\HomepageChanged;
use App\Events\LiveUpdateAdded;
use App\Events\NewsDeleted;
use App\Events\NewsPublished;
use App\Events\NewsUpdated;
use App\Listeners\FlushContentCache;
use App\Models\News;
use App\Support\ContentCache;
use Illuminate\Support\Facades\Event;

it('clears cached content on every content event', function (Closure $dispatch) {
    $cache = app(ContentCache::class);
    $builds = 0;
    $build = function () use (&$builds) {
        return ++$builds;
    };

    $cache->remember('key', 60, $build);
    expect($cache->remember('key', 60, $build))->toBe(1);

    $dispatch(News::factory()->create());

    expect($cache->remember('key', 60, $build))->toBe(2);
})->with([
    'published' => fn (News $news) => NewsPublished::dispatch($news),
    'updated' => fn (News $news) => NewsUpdated::dispatch($news),
    'deleted' => fn (News $news) => NewsDeleted::dispatch($news),
    'live update' => fn (News $news) => LiveUpdateAdded::dispatch($news),
    'homepage' => fn () => HomepageChanged::dispatch(),
]);

it('registers the listener once for each event', function (string $event) {
    Event::fake();

    Event::assertListening($event, FlushContentCache::class);
    // Registered twice would mean every cache write and purge happens twice.
    $listeners = app('events')->getRawListeners()[$event] ?? [];
    expect($listeners)->toHaveCount(count(array_unique($listeners, SORT_REGULAR)));
})->with([NewsPublished::class, NewsUpdated::class, NewsDeleted::class, LiveUpdateAdded::class, HomepageChanged::class]);
