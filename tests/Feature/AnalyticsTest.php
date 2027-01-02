<?php

declare(strict_types=1);

use App\Jobs\SendBreakingPush;
use App\Models\DailyView;
use App\Models\News;
use App\Models\Reporter;
use App\Models\User;
use App\Support\Reports;
use App\Support\Settings;
use Illuminate\Support\Facades\Queue;
use NotificationChannels\WebPush\PushSubscription;

it('counts readings by day', function () {
    $news = News::factory()->published()->create();

    $this->post("/v/{$news->id}");
    $this->post("/v/{$news->id}");
    $this->travel(1)->days();
    $this->post("/v/{$news->id}");

    expect(DailyView::query()->orderBy('day')->pluck('views')->all())->toEqual([2, 1]);
});

it('reports by story, reporter and account for 7 and 30 days', function () {
    $editor = User::factory()->create(['name' => 'Desk Person']);
    $reporter = Reporter::factory()->create(['name' => 'Field Person']);
    $news = News::factory()->published()->create(['user_id' => $editor->id, 'reporter_id' => $reporter->id, 'published_at' => now()->subDays(20)]);

    DailyView::query()->insert([
        ['news_id' => $news->id, 'day' => now()->toDateString(), 'views' => 5],
        ['news_id' => $news->id, 'day' => now()->subDays(6)->toDateString(), 'views' => 2],
        ['news_id' => $news->id, 'day' => now()->subDays(10)->toDateString(), 'views' => 100],
    ]);

    $reports = app(Reports::class);

    expect($reports->total(7))->toBe(7)
        ->and($reports->total(30))->toBe(107)
        ->and((int) $reports->reporters(7)->sole()->period_views)->toBe(7)
        ->and((int) $reports->accounts(30)->sole()->period_views)->toBe(107)
        ->and((int) $reports->accounts(30)->sole()->period_stories)->toBe(1)
        ->and((int) $reports->accounts(7)->sole()->period_stories)->toBe(0);

    $this->actingAs(User::factory()->onlineHead()->create())->get('/admin/analytics?days=30')
        ->assertOk()->assertSee('Desk Person')->assertSee('Field Person')->assertSee('107');
});

it('shows today on the dashboard', function () {
    $editor = User::factory()->create(['name' => 'Desk Person']);
    $news = News::factory()->published()->create(['title' => 'Out today', 'user_id' => $editor->id, 'published_at' => now()]);
    News::factory()->create(['created_at' => now()->subDays(2)]);
    DailyView::add($news->id, 4);

    $this->actingAs($editor)->get('/admin')->assertOk()
        ->assertSee('Out today')
        ->assertSee('1 more than yesterday')
        ->assertSee('1 draft older than a day')
        ->assertSee('1 news without a main picture')
        ->assertSeeInOrder(['Team today', 'Desk Person']);
});

it('never lists a Superadmin in Team today', function () {
    $hidden = User::factory()->superadmin()->create(['name' => 'Hidden Person']);
    News::factory()->published()->create(['user_id' => $hidden->id, 'published_at' => now()]);

    $this->actingAs($hidden)->get('/admin')->assertOk()->assertSee('Nobody has published yet today');
});

it('sends the latest breaking news once, and only for those allowed', function () {
    config(['webpush.vapid.public_key' => 'test-public', 'webpush.vapid.private_key' => 'test-private']);
    app(Settings::class)->set('features', ['webpush' => true]);
    PushSubscription::query()->create(['subscribable_type' => 'guest', 'subscribable_id' => 1, 'endpoint' => 'https://fcm.googleapis.com/x']);
    Queue::fake();
    $news = News::factory()->published()->create(['is_breaking' => true, 'published_at' => now()]);

    $this->actingAs(User::factory()->create())->post("/admin/push/breaking/{$news->id}")->assertForbidden();

    $head = User::factory()->onlineHead()->create();
    $this->actingAs($head)->get('/admin')->assertSee('Send notification');
    $this->actingAs($head)->post("/admin/push/breaking/{$news->id}")->assertSessionHas('status');
    $this->actingAs($head)->post("/admin/push/breaking/{$news->id}")->assertSessionHasErrors('push');

    Queue::assertPushed(SendBreakingPush::class, 1);
});

it('is closed to Sub-editors', function () {
    $this->actingAs(User::factory()->create())->get('/admin/analytics')->assertForbidden();
});

it('never shows a hidden account', function () {
    $hidden = User::factory()->superadmin()->create(['name' => 'Hidden Person', 'email' => 'hidden@example.com']);
    $news = News::factory()->published()->create(['user_id' => $hidden->id]);
    DailyView::add($news->id, 3);

    $this->actingAs(User::factory()->admin()->create());

    foreach (['/admin', '/admin/analytics'] as $address) {
        $this->get($address)->assertOk()->assertDontSee('Hidden Person')->assertDontSee('hidden@example.com');
    }
});

it('forgets old days', function () {
    $news = News::factory()->published()->create();
    DailyView::query()->insert(['news_id' => $news->id, 'day' => now()->subDays(100)->toDateString(), 'views' => 1]);

    $this->artisan('model:prune', ['--model' => [DailyView::class]]);

    expect(DailyView::query()->count())->toBe(0);
});
