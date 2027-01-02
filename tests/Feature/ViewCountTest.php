<?php

declare(strict_types=1);

use App\Models\News;
use App\Support\Views\RedisViewCounter;
use App\Support\Views\ViewCounter;
use Illuminate\Support\Facades\Redis;

it('counts a reading without a token and without touching the edit time', function () {
    $news = News::factory()->published()->create();
    $edited = $news->fresh()->updated_at;
    $this->travel(1)->hours();

    $this->post("/v/{$news->id}")->assertNoContent();
    $this->post("/v/{$news->id}")->assertNoContent();

    expect((int) $news->fresh()->views)->toBe(2)
        ->and($news->fresh()->updated_at->equalTo($edited))->toBeTrue();
});

it('ignores drafts and unknown stories', function () {
    $draft = News::factory()->create();

    $this->post("/v/{$draft->id}")->assertNoContent();
    $this->post('/v/9999')->assertNoContent();

    expect((int) $draft->fresh()->views)->toBe(0);
});

it('sends the beacon from a news page', function () {
    $news = News::factory()->published()->create();

    $this->get($news->load('category')->url())->assertSee('data-view="/v/'.$news->id.'"', false);
});

it('gathers counts in Redis and writes them later', function () {
    config(['pressmedia.views.buffer' => 'redis']);
    $news = News::factory()->published()->create();

    Redis::shouldReceive('hincrby')->once()->with('views:pending', (string) $news->id, 1);
    app(ViewCounter::class)->record($news->id);
    expect((int) $news->fresh()->views)->toBe(0);

    Redis::shouldReceive('exists')->with('views:writing')->andReturn(0);
    Redis::shouldReceive('exists')->with('views:pending')->andReturn(1);
    Redis::shouldReceive('rename')->once();
    Redis::shouldReceive('hgetall')->andReturn([(string) $news->id => '5']);
    Redis::shouldReceive('hdel')->once();

    expect(app(ViewCounter::class))->toBeInstanceOf(RedisViewCounter::class)
        ->and(app(ViewCounter::class)->flush())->toBe(1)
        ->and((int) $news->fresh()->views)->toBe(5);
});
