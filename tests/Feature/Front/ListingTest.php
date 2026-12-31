<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\News;
use App\Models\Tag;

it('lists a category together with its sub-categories', function () {
    $top = Category::factory()->create(['slug' => 'sports']);
    $child = Category::factory()->create(['slug' => 'cricket', 'parent_id' => $top->id, 'name' => 'ক্রিকেট']);
    News::factory()->published()->create(['category_id' => $child->id, 'title' => 'ক্রিকেটের খবর']);

    $this->get('/sports')->assertOk()->assertSee('ক্রিকেটের খবর')->assertSee('ক্রিকেট');
    $this->get('/cricket')->assertOk()->assertSee('ক্রিকেটের খবর');
});

it('pages a category and shows each story once', function () {
    $category = Category::factory()->create(['slug' => 'national']);
    foreach (range(1, 17) as $i) {
        News::factory()->published()->create(['category_id' => $category->id, 'title' => "story-{$i}-end", 'published_at' => now()->subMinutes($i)]);
    }

    $first = (string) $this->get('/national')->assertOk()->assertSee('page=2', false)->getContent();
    // The sidebar's "most read" may repeat a story; the page's own list may not.
    expect(substr_count(\Illuminate\Support\Str::before($first, '<aside'), '>story-1-end</a>'))->toBe(1)
        ->and($first)->not->toContain('story-16-end</a></h2>');

    $this->get('/national?page=2')->assertOk()->assertSee('story-17-end');
});

it('answers 404 for unknown and switched-off categories', function () {
    Category::factory()->create(['slug' => 'old', 'is_active' => false]);

    $this->get('/old')->assertNotFound();
    $this->get('/nothing-here')->assertNotFound();
});

it('lists the stories of a tag', function () {
    $news = News::factory()->published()->create(['title' => 'ট্যাগ করা খবর']);
    $tag = Tag::named('budget');
    $news->tags()->attach($tag);

    $this->get('/tag/'.$tag->slug)->assertOk()->assertSee('ট্যাগ করা খবর');
    $this->get('/tag/none')->assertNotFound();
});

it('shows one day of the archive', function () {
    $this->travelTo('2026-12-31 15:00');
    News::factory()->published()->create(['title' => 'আজকের খবর', 'published_at' => '2026-12-31 09:00']);
    News::factory()->published()->create(['title' => 'গতকালের খবর', 'published_at' => '2026-12-30 23:59']);

    $this->get('/archive?date=2026-12-30')->assertRedirect('/archive/2026-12-30');
    $this->get('/archive')->assertRedirect('/archive/2026-12-31');

    // The sidebar also lists the latest stories, so look inside the list only.
    $list = strstr((string) $this->get('/archive/2026-12-30')->assertOk()->getContent(), '<aside', true);
    expect($list)->toContain('গতকালের খবর')->not->toContain('আজকের খবর</a></h2>');

    $this->get('/archive/2026-02-30')->assertNotFound();
    $this->get('/archive/2027-01-01')->assertNotFound();
});
