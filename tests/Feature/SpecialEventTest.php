<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\News;
use App\Models\SpecialEvent;
use App\Models\User;
use App\Support\Features;

beforeEach(function () {
    $this->actingAs(User::factory()->onlineHead()->create());
});

it('does not exist while the feature is off', function () {
    $this->get('/admin/events')->assertNotFound();
    $this->get('/admin/news/create')->assertDontSee('name="event_id"', false);
});

describe('with the feature on', function () {
    beforeEach(fn () => app(Features::class)->set('events', true));

    it('creates, edits and deletes an event', function () {
        $this->post('/admin/events', [
            'name' => 'নির্বাচন', 'slug' => 'election', 'starts_at' => '2027-01-01', 'ends_at' => '2027-01-31', 'is_active' => '1',
        ])->assertRedirect(route('admin.events.index'));

        $event = SpecialEvent::query()->firstOrFail();
        expect($event->ends_at->format('Y-m-d H:i'))->toBe('2027-01-31 23:59');

        $this->put("/admin/events/{$event->id}", ['name' => 'নতুন', 'slug' => 'election', 'starts_at' => '2027-01-01'])
            ->assertSessionHasNoErrors();
        $news = News::factory()->create(['event_id' => $event->id]);

        $this->delete("/admin/events/{$event->id}")->assertRedirect();
        expect($news->fresh()->event_id)->toBeNull();
    });

    it('refuses an end before the start', function () {
        $this->post('/admin/events', ['name' => 'x', 'slug' => 'x', 'starts_at' => '2027-02-01', 'ends_at' => '2027-01-01'])
            ->assertSessionHasErrors('ends_at');
    });

    it('offers only running events on the news form', function () {
        $running = SpecialEvent::factory()->create(['name' => 'Running Cup']);
        $ended = SpecialEvent::factory()->create(['name' => 'Old Cup', 'ends_at' => now()->subHour()]);
        SpecialEvent::factory()->create(['name' => 'Later Cup', 'starts_at' => now()->addWeek()]);

        $this->get('/admin/news/create')->assertSee('Running Cup')->assertDontSee('Old Cup')->assertDontSee('Later Cup');

        $data = ['title' => 't', 'category_id' => Category::factory()->create()->id, 'action' => 'save'];
        $this->post('/admin/news', [...$data, 'event_id' => $ended->id])->assertSessionHasErrors('event_id');
        $this->post('/admin/news', [...$data, 'event_id' => $running->id])->assertSessionHasNoErrors();
    });

    it('is closed to sub-editors', function () {
        $this->actingAs(User::factory()->create())->get('/admin/events')->assertForbidden();
    });
});
