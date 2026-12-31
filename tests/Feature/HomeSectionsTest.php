<?php

declare(strict_types=1);

use App\Enums\SectionType;
use App\Models\Category;
use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\News;
use App\Models\SpecialEvent;
use App\Support\Features;
use App\Support\Home\HomePage;
use App\Support\Home\Pins;

/** A published story; a smaller age is newer. */
function item(string $title, int $age = 1, array $attributes = []): News
{
    return News::factory()->published()->create(['title' => $title, 'published_at' => now()->subMinutes($age), ...$attributes]);
}

/** @return list<string> */
function titles(HomeSection $section): array
{
    return app($section->type->resolver())->resolve($section)->pluck('title')->all();
}

it('fills a section with the newest stories when nothing is pinned', function () {
    $section = HomeSection::factory()->create(['items' => 3]);
    item('old', 30);
    item('new', 1);
    item('middle', 10);
    item('oldest', 40);
    News::factory()->create(['title' => 'draft']);

    expect(titles($section))->toBe(['new', 'middle', 'old']);
});

it('puts pinned stories at their positions and fills the gaps', function () {
    $section = HomeSection::factory()->create(['items' => 3]);
    $pinned = item('pinned', 60);
    item('a', 1);
    item('b', 2);
    app(Pins::class)->set($pinned, $section->id, 2);

    expect(titles($section))->toBe(['a', 'pinned', 'b']);
});

it('drops a pin once it has expired', function () {
    $section = HomeSection::factory()->create(['items' => 2]);
    app(Pins::class)->set(item('pinned', 60), $section->id, 1, now()->addHour()->toDateTimeString());
    item('a', 1);
    item('b', 2);

    expect(titles($section))->toBe(['pinned', 'a']);

    $this->travel(2)->hours();
    expect(titles($section))->toBe(['a', 'b']);
});

it('keeps one pin per story and one story per place', function () {
    $section = HomeSection::factory()->create();
    $first = item('first');
    $second = item('second');

    app(Pins::class)->set($first, $section->id, 1);
    app(Pins::class)->set($first, $section->id, 2);
    app(Pins::class)->set($second, $section->id, 2);

    expect(HomePlacement::query()->pluck('news_id')->all())->toBe([$second->id]);
});

it('leads with stories marked lead, then the newest', function () {
    $section = HomeSection::factory()->create(['type' => SectionType::Lead, 'items' => 3]);
    item('newest', 1);
    item('lead', 50, ['is_lead' => true]);
    item('second', 2);

    expect(titles($section))->toBe(['lead', 'newest', 'second']);
});

it('shows only fresh breaking news', function () {
    $section = HomeSection::factory()->create(['type' => SectionType::Breaking]);
    item('fresh', 5, ['is_breaking' => true]);
    item('stale', 60 * 30, ['is_breaking' => true]);
    item('plain');

    expect(titles($section))->toBe(['fresh']);
});

it('includes sub-categories in a category block', function () {
    $top = Category::factory()->create();
    $child = Category::factory()->create(['parent_id' => $top->id]);
    $section = HomeSection::factory()->create(['type' => SectionType::Category, 'category_id' => $top->id]);
    item('inside', 1, ['category_id' => $child->id]);
    item('outside');

    expect(titles($section))->toBe(['inside']);
});

it('hides an event block when the event is over', function () {
    app(Features::class)->set('events', true);
    $event = SpecialEvent::factory()->create();
    $section = HomeSection::factory()->create(['type' => SectionType::Event, 'event_id' => $event->id]);
    item('covered', 1, ['event_id' => $event->id]);

    expect(titles($section))->toBe(['covered']);

    $event->update(['ends_at' => now()->subMinute()]);
    expect(titles($section->fresh()))->toBe([]);
});

it('does not repeat the lead further down the page', function () {
    HomeSection::factory()->create(['type' => SectionType::Lead, 'items' => 1, 'sort_order' => 1]);
    HomeSection::factory()->create(['items' => 3, 'sort_order' => 2]);
    item('top', 1);
    item('next', 2);

    $built = app(HomePage::class)->build();

    expect($built[0]['news']->pluck('title')->all())->toBe(['top'])
        ->and($built[1]['news']->pluck('title')->all())->toBe(['next']);
});
