<?php

declare(strict_types=1);

use App\Enums\SectionType;
use App\Events\NewsPublished;
use App\Jobs\PurgeCloudflare;
use App\Models\Category;
use App\Models\HomeSection;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

function queriesFor(Closure $request): int
{
    DB::enableQueryLog();
    DB::flushQueryLog();
    $request();

    return count(DB::getQueryLog());
}

it('lets Cloudflare keep public pages and sets no cookie on them', function () {
    Category::factory()->create(['slug' => 'national']);

    foreach (['/', '/national', '/archive/2026-01-01'] as $url) {
        $response = $this->get($url)->assertOk();
        expect($response->headers->get('Cache-Control'))->toContain('public')->toContain('s-maxage=300')
            ->and($response->headers->getCookies())->toBeEmpty();
    }
});

it('never lets the admin panel or a missing page be kept', function () {
    expect($this->get('/admin/login')->headers->get('Cache-Control'))->not->toContain('s-maxage')
        ->and($this->get('/nothing-here')->headers->get('Cache-Control'))->not->toContain('s-maxage');
});

it('builds the homepage and menu once, and again after a change', function () {
    $category = Category::factory()->create(['name' => 'পুরোনো নাম']);
    News::factory()->published()->create(['category_id' => $category->id, 'title' => 'প্রথম খবর']);
    HomeSection::factory()->create(['type' => SectionType::Category, 'category_id' => $category->id, 'items' => 4]);

    $first = queriesFor(fn () => $this->get('/')->assertSee('প্রথম খবর')->assertSee('পুরোনো নাম'));
    $second = queriesFor(fn () => $this->get('/')->assertSee('প্রথম খবর')->assertSee('পুরোনো নাম'));
    expect($second)->toBeLessThan($first)->toBeLessThanOrEqual(2);

    $category->update(['name' => 'নতুন নাম']);
    News::factory()->published()->create(['category_id' => $category->id, 'title' => 'দ্বিতীয় খবর']);

    $this->get('/')->assertSee('নতুন নাম')->assertSee('দ্বিতীয় খবর')->assertDontSee('পুরোনো নাম');
});

it('purges Cloudflare only when it is set up', function () {
    Queue::fake();
    $news = News::factory()->published()->create();

    NewsPublished::dispatch($news);
    Queue::assertNotPushed(PurgeCloudflare::class);

    config(['pressmedia.cloudflare' => ['token' => 't', 'zone' => 'z']]);
    NewsPublished::dispatch($news);
    Queue::assertPushed(PurgeCloudflare::class, fn (PurgeCloudflare $job) => in_array(route('home'), $job->urls, true)
        && in_array($news->fresh()->load('category')->url(), $job->urls, true));
});

it('asks Cloudflare to remove the addresses', function () {
    Http::fake(['api.cloudflare.com/*' => Http::response(['success' => true])]);
    config(['pressmedia.cloudflare' => ['token' => 't', 'zone' => 'z']]);

    (new PurgeCloudflare(['https://example.test/']))->handle();

    Http::assertSent(fn ($request) => $request->url() === 'https://api.cloudflare.com/client/v4/zones/z/purge_cache'
        && $request['files'] === ['https://example.test/'] && $request->hasHeader('Authorization', 'Bearer t'));
});

it('does not put a hidden account into cached public data', function () {
    $superadmin = User::factory()->superadmin()->create(['name' => 'Hidden Root', 'email' => 'hidden-root@example.test']);
    News::factory()->published()->create(['user_id' => $superadmin->id]);

    $this->get('/')->assertDontSee('Hidden Root');
    $this->get('/')->assertDontSee('Hidden Root')->assertDontSee('hidden-root@example.test');
});
