<?php

declare(strict_types=1);

use App\Events\HomepageChanged;
use App\Models\Category;
use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    $this->head = User::factory()->onlineHead()->create();
    $this->actingAs($this->head);
});

it('adds, edits, reorders and deletes sections', function () {
    Event::fake([HomepageChanged::class]);
    $category = Category::factory()->create(['name' => 'খেলা']);

    $this->post('/admin/homepage', ['type' => 'category', 'category_id' => $category->id, 'items' => 4, 'style' => 'grid', 'is_active' => '1'])
        ->assertRedirect(route('admin.homepage.index'));
    $this->post('/admin/homepage', ['type' => 'latest', 'items' => 5, 'is_active' => '1'])->assertSessionHasNoErrors();

    [$first, $second] = HomeSection::query()->orderBy('sort_order')->get()->all();
    $this->get('/admin/homepage')->assertOk()->assertSee('খেলা');

    $this->postJson('/admin/homepage/reorder', ['ids' => [$second->id, $first->id]])->assertOk();
    expect(HomeSection::query()->orderBy('sort_order')->first()->id)->toBe($second->id);

    $this->put("/admin/homepage/{$first->id}", ['category_id' => $category->id, 'title' => 'মাঠ', 'items' => 6])->assertSessionHasNoErrors();
    expect($first->fresh()->title)->toBe('মাঠ')->and($first->fresh()->is_active)->toBeFalse();

    $this->delete("/admin/homepage/{$first->id}")->assertRedirect();
    expect(HomeSection::query()->count())->toBe(1);
    Event::assertDispatched(HomepageChanged::class);
});

it('validates what each type needs', function () {
    $this->post('/admin/homepage', ['type' => 'category', 'items' => 4])->assertSessionHasErrors('category_id');
    $this->post('/admin/homepage', ['type' => 'latest', 'items' => 40])->assertSessionHasErrors('items');
    // Events are switched off, so no event block can be added.
    $this->post('/admin/homepage', ['type' => 'event', 'items' => 4])->assertSessionHasErrors('type');
});

it('is closed to sub-editors, who can still pin from the news form', function () {
    $this->actingAs(User::factory()->create());
    $section = HomeSection::factory()->create();
    $category = Category::factory()->create();

    $this->get('/admin/homepage')->assertForbidden();
    $this->get('/admin/news/create')->assertSee('name="pin_section"', false);

    $this->post('/admin/news', ['title' => 't', 'category_id' => $category->id, 'action' => 'save', 'pin_section' => $section->id, 'pin_position' => 2])
        ->assertSessionHasNoErrors();

    $news = News::query()->firstOrFail();
    expect(HomePlacement::query()->firstOrFail()->only(['news_id', 'position']))->toBe(['news_id' => $news->id, 'position' => 2]);

    // Choosing "not pinned" removes it.
    $this->put("/admin/news/{$news->id}", ['title' => 't', 'category_id' => $category->id, 'action' => 'save', 'pin_section' => ''])
        ->assertSessionHasNoErrors();
    expect(HomePlacement::query()->count())->toBe(0);
});

it('unpins from the homepage screen', function () {
    $section = HomeSection::factory()->create();
    $news = News::factory()->published()->create(['title' => 'Pinned story']);
    $pin = HomePlacement::query()->create(['home_section_id' => $section->id, 'news_id' => $news->id, 'position' => 1]);

    $this->get('/admin/homepage')->assertSee('Pinned story');
    $this->delete("/admin/homepage/pins/{$pin->id}")->assertRedirect();
    expect(HomePlacement::query()->count())->toBe(0);
});

it('names untitled sections in English on the admin screen', function () {
    HomeSection::factory()->create();

    $this->get('/admin/homepage')->assertSee('Latest')->assertDontSee('site.section_titles');
});
