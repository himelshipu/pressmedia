<?php

declare(strict_types=1);

use App\Events\NewsPublished;
use App\Events\NewsUpdated;
use App\Jobs\SendBreakingPush;
use App\Models\Category;
use App\Models\News;
use App\Models\User;
use App\Notifications\BreakingNewsPush;
use App\Support\Push\Audience;
use App\Support\Settings;
use Illuminate\Support\Facades\Queue;
use NotificationChannels\WebPush\PushSubscription;
use NotificationChannels\WebPush\WebPushChannel;

beforeEach(function () {
    config(['webpush.vapid.public_key' => 'test-public', 'webpush.vapid.private_key' => 'test-private']);
    app(Settings::class)->set('features', ['webpush' => true]);
    $this->device = ['endpoint' => 'https://fcm.googleapis.com/fcm/send/abc', 'keys' => ['p256dh' => 'BKey_1', 'auth' => 'auth-1']];
});

it('subscribes a device once and lets it leave', function () {
    $this->postJson('/push/subscriptions', $this->device)->assertNoContent();
    $this->postJson('/push/subscriptions', $this->device)->assertNoContent();

    expect(PushSubscription::query()->count())->toBe(1);

    $this->deleteJson('/push/subscriptions', ['endpoint' => $this->device['endpoint']])->assertNoContent();

    expect(PushSubscription::query()->count())->toBe(0);
});

it('refuses addresses that are not a browser push service', function (string $endpoint) {
    $this->postJson('/push/subscriptions', ['endpoint' => $endpoint] + $this->device)->assertUnprocessable();
})->with([
    'http://fcm.googleapis.com/x',
    'https://127.0.0.1/x',
    'https://example.com/x',
    'https://evilfcm.googleapis.com.example.com/x',
    'https://fcm.googleapis.com:8080/x',
]);

it('does not exist while the feature is off', function () {
    app(Settings::class)->set('features', ['webpush' => false]);

    $this->postJson('/push/subscriptions', $this->device)->assertNotFound();
    $this->get('/search')->assertDontSee('pushAlerts', false);
});

it('offers the button while the feature is on', function () {
    $this->get('/search')->assertSee('pushAlerts', false)->assertDontSee('test-private');
});

it('pushes a breaking story once, and nothing else', function () {
    Queue::fake();

    $plain = News::factory()->published()->create();
    NewsPublished::dispatch($plain);
    Queue::assertNotPushed(SendBreakingPush::class);

    $breaking = News::factory()->published()->create(['is_breaking' => true, 'send_push' => true]);
    NewsPublished::dispatch($breaking);
    NewsUpdated::dispatch($breaking);
    Queue::assertPushed(SendBreakingPush::class, 1);
});

it('leaves old stories alone', function () {
    Queue::fake();

    NewsUpdated::dispatch(News::factory()->published()->create(['is_breaking' => true, 'send_push' => true, 'published_at' => now()->subDays(3)]));

    Queue::assertNotPushed(SendBreakingPush::class);
});

it('sends the story to the subscribed devices', function () {
    Queue::fake();
    $this->mock(WebPushChannel::class)->shouldReceive('send')->once()
        ->withArgs(fn (Audience $audience) => $audience->subscriptions->count() === 1);
    $this->postJson('/push/subscriptions', $this->device);
    $news = News::factory()->published()->create(['is_breaking' => true, 'send_push' => true]);

    (new SendBreakingPush($news->id))->handle();

    $message = (new BreakingNewsPush($news->load('category')))->toWebPush(new Audience(collect()), new BreakingNewsPush($news))->toArray();
    expect($message['body'])->toBe($news->title)->and($message['data']['url'])->toBe($news->url());
});

it('lets only editors who may send alerts choose to', function () {
    Queue::fake();
    $category = Category::factory()->create();
    $story = fn (string $title) => ['title' => $title, 'body' => '<p>কথা</p>', 'category_id' => $category->id, 'action' => 'publish', 'is_breaking' => '1', 'send_push' => '1'];

    $this->actingAs(User::factory()->create())->post('/admin/news', $story('প্রথম'))->assertSessionHasNoErrors();
    Queue::assertNotPushed(SendBreakingPush::class);
    $this->get('/admin/news/create')->assertDontSee('name="send_push"', false);

    $this->actingAs(User::factory()->admin()->create())->post('/admin/news', $story('দ্বিতীয়'))->assertSessionHasNoErrors();
    Queue::assertPushed(SendBreakingPush::class, 1);
    $this->get('/admin/news/create')->assertSee('name="send_push"', false);
});

it('stays quiet about a breaking story nobody chose to send', function () {
    Queue::fake();

    NewsPublished::dispatch(News::factory()->published()->create(['is_breaking' => true]));

    Queue::assertNotPushed(SendBreakingPush::class);
});
