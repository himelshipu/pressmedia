<?php

declare(strict_types=1);

use App\Models\News;
use App\Models\Page;
use App\Models\Reporter;
use App\Models\SpecialEvent;
use App\Models\User;
use App\Support\Features;

it('shows a reporter with their reports and total', function () {
    $reporter = Reporter::factory()->create(['name' => 'তানজিলা', 'slug' => 'tanjila']);
    News::factory()->published()->create(['reporter_id' => $reporter->id, 'title' => 'তার রিপোর্ট']);
    News::factory()->create(['reporter_id' => $reporter->id]);

    $this->get("/reporter/{$reporter->id}/tanjila")->assertOk()->assertSee('তার রিপোর্ট')->assertSee('১টি রিপোর্ট');
    $this->get("/reporter/{$reporter->id}")->assertRedirect("/reporter/{$reporter->id}/tanjila");
});

it('keeps a departed reporter online but off the list', function () {
    $reporter = Reporter::factory()->create(['name' => 'Gone Person', 'is_active' => false]);

    $this->get(route('reporter', [$reporter->id, $reporter->slug]))->assertOk();
    $this->get('/reporters')->assertOk()->assertDontSee('Gone Person');

    app(Features::class)->set('reporters_page', false);
    $this->get('/reporters')->assertNotFound();
});

it('shows an event with its stories only while it exists for readers', function () {
    $event = SpecialEvent::factory()->create(['slug' => 'budget']);
    News::factory()->published()->create(['event_id' => $event->id, 'title' => 'বাজেটের খবর']);

    $this->get('/event/budget')->assertNotFound();

    app(Features::class)->set('events', true);
    $this->get('/event/budget')->assertOk()->assertSee('বাজেটের খবর');

    $event->update(['starts_at' => now()->addWeek()]);
    $this->get('/event/budget')->assertNotFound();
});

it('lets an admin write a fixed page, which readers then see', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/admin/pages', ['title' => 'যোগাযোগ', 'slug' => 'contact', 'body' => '<p>ঠিকানা</p><script>alert(1)</script>'])
        ->assertRedirect(route('admin.pages.index'));

    expect(Page::query()->firstOrFail()->body)->toBe('<p>ঠিকানা</p>');
    $this->get('/page/contact')->assertOk()->assertSee('<p>ঠিকানা</p>', false);
});

it('treats an empty editor as no page', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/admin/pages', ['title' => 'x', 'slug' => 'x', 'body' => '<p></p>']);

    $this->get('/page/x')->assertNotFound();
});

it('keeps page editing from everyone but admins', function (string $state) {
    $this->actingAs(User::factory()->{$state}()->create())->get('/admin/pages')->assertForbidden();
})->with(['onlineHead']);
