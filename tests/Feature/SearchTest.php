<?php

declare(strict_types=1);

use App\Events\NewsPublished;
use App\Listeners\IndexPublishedNews;
use App\Models\News;
use Illuminate\Support\Facades\Event;

it('finds published stories by Bangla words', function () {
    News::factory()->published()->create(['title' => 'পদ্মা সেতুতে নতুন রেকর্ড']);
    News::factory()->published()->create(['title' => 'অন্য একটি খবর']);
    News::factory()->create(['title' => 'পদ্মা নিয়ে খসড়া']);
    News::factory()->published()->create(['title' => 'পদ্মার ভবিষ্যৎ খবর', 'published_at' => now()->addDay()]);

    $this->get('/search?q='.urlencode('পদ্মা'))->assertOk()
        ->assertSee('পদ্মা সেতুতে নতুন রেকর্ড')
        ->assertDontSee('অন্য একটি খবর')
        ->assertDontSee('পদ্মা নিয়ে খসড়া')
        ->assertDontSee('পদ্মার ভবিষ্যৎ খবর')
        ->assertSee('content="noindex, follow"', false);
});

it('keeps only "q" in the address of the next page', function () {
    News::factory()->count(16)->published()->create(['title' => 'বন্যা']);

    $this->get('/search?q='.urlencode('বন্যা'))
        ->assertSee('q='.urlencode('বন্যা').'&amp;page=2', false)
        ->assertDontSee('query=', false);
});

it('asks for more letters and ignores odd input', function (string $address) {
    $this->get($address)->assertOk()->assertSee(__('site.search_hint'));
})->with(['/search', '/search?q=a', '/search?q[]=a']);

it('is reached from the header', function () {
    News::factory()->published()->create();

    $this->get('/')->assertSee('href="'.route('search').'"', false);
});

it('indexes a story when it is published', function () {
    Event::fake([NewsPublished::class]);
    Event::assertListening(NewsPublished::class, IndexPublishedNews::class);
});
