<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\News;
use App\Models\Reporter;
use App\Models\Tag;
use App\Models\User;

beforeEach(function () {
    $this->category = Category::factory()->create(['slug' => 'economy', 'name' => 'অর্থনীতি']);
});

function story(array $attributes = []): News
{
    return News::factory()->published()->create(['category_id' => test()->category->id, ...$attributes]);
}

it('shows the story, its byline, tags and related news', function () {
    $reporter = Reporter::factory()->create(['name' => 'রাকিব', 'slug' => 'rakib']);
    $news = story(['title' => 'মূল খবর', 'slug' => 'main-story', 'reporter_id' => $reporter->id]);
    $news->body()->create(['body' => '<p>বিস্তারিত লেখা</p>']);
    $news->tags()->attach(Tag::named('রপ্তানি'));
    story(['title' => 'আরেক খবর']);

    $this->get("/economy/news/{$news->id}/main-story")
        ->assertOk()
        ->assertSee('<p>বিস্তারিত লেখা</p>', false)
        ->assertSee(route('reporter', [$reporter->id, 'rakib']))
        ->assertSee('#রপ্তানি')
        ->assertSee('সংশ্লিষ্ট খবর')
        ->assertSee('আরেক খবর');
});

it('does not link a written byline', function () {
    $news = story(['byline_text' => 'বগুড়া প্রতিনিধি']);

    $this->get($news->load('category')->url())->assertOk()->assertSee('বগুড়া প্রতিনিধি')->assertDontSee('/reporter/', false);
});

it('redirects every other address of the story to the right one', function (string $path) {
    $news = story(['slug' => 'right-slug']);

    $this->get(str_replace('{id}', (string) $news->id, $path))
        ->assertStatus(301)
        ->assertRedirect("/economy/news/{$news->id}/right-slug");
})->with(['/economy/news/{id}', '/economy/news/{id}/wrong', '/sports/news/{id}/right-slug']);

it('hides drafts, scheduled and deleted stories', function (array $attributes, bool $delete) {
    $news = story($attributes);

    if ($delete) {
        $news->delete();
    }

    $this->get("/economy/news/{$news->id}")->assertNotFound()->assertSee('পাতাটি পাওয়া যায়নি');
})->with([
    'draft' => [['status' => 'draft'], false],
    'scheduled' => [['published_at' => '2099-01-01'], false],
    'deleted' => [[], true],
]);

it('never names a hidden publisher', function () {
    $superadmin = User::factory()->superadmin()->create(['name' => 'Hidden Provider', 'email' => 'root@provider.test']);
    $news = story(['user_id' => $superadmin->id]);

    foreach (['/', $news->load('category')->url(), '/economy'] as $page) {
        $this->get($page)->assertOk()->assertDontSee('Hidden Provider')->assertDontSee('root@provider.test');
    }
});
