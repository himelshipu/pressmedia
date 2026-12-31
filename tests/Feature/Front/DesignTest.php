<?php

declare(strict_types=1);

use App\Enums\SectionType;
use App\Models\Category;
use App\Models\HomeSection;
use App\Models\News;
use App\Models\Reporter;
use App\Models\SpecialEvent;
use App\Models\User;
use App\Support\ArticleBody;
use App\Support\Features;
use App\Support\Settings;

it('cuts a story after the third paragraph, never inside a quote', function () {
    [$before, $after] = ArticleBody::split('<p>1</p><blockquote><p>q</p></blockquote><p>2</p><p>3</p><p>4</p>');

    expect($before)->toEndWith('<p>3</p>')->and($after)->toBe('<p>4</p>');
    expect(ArticleBody::split('<p>1</p><p>2</p><p>3</p>'))->toBe(['<p>1</p><p>2</p><p>3</p>', '']);
});

it('writes the logo from the site name, or shows the picture from settings', function () {
    app(Settings::class)->set('site_name', 'নমুনা বার্তা');
    News::factory()->published()->create();

    $this->get('/')->assertSee('নমুনা <span>বার্তা</span>', false);

    app(Settings::class)->set('logo', 'brand/logo.webp');
    $this->get('/')->assertSee('storage/brand/logo.webp', false);
});

it('links the social accounts that are set', function () {
    app(Settings::class)->set('facebook_url', 'https://facebook.com/sample');
    News::factory()->published()->create();

    $this->get('/')->assertSee('https://facebook.com/sample', false)->assertDontSee('aria-label="YouTube"', false);
});

it('shows a band without stories, opinion cards and reporters on the homepage', function () {
    app(Features::class)->set('events', true);
    $event = SpecialEvent::factory()->create(['name' => 'বড় আয়োজন', 'is_active' => true]);
    $opinion = Category::factory()->create();
    $reporter = Reporter::factory()->create(['name' => 'লেখক এক', 'designation' => 'কলাম লেখক']);
    News::factory()->published()->create(['event_id' => $event->id, 'category_id' => $opinion->id, 'reporter_id' => $reporter->id, 'title' => 'মতামতের লেখা']);

    HomeSection::query()->create(['type' => SectionType::Event, 'event_id' => $event->id, 'style' => 'banner', 'items' => 3, 'sort_order' => 1]);
    HomeSection::query()->create(['type' => SectionType::Category, 'category_id' => $opinion->id, 'style' => 'opinion', 'items' => 4, 'sort_order' => 2]);

    $this->get('/')->assertOk()
        ->assertSee('class="event"', false)
        ->assertSee('বড় আয়োজন')
        ->assertSee('class="opinions"', false)
        ->assertSee('লেখক এক · কলাম লেখক');
});

it('shows the category description and its reporters, but never a hidden account', function () {
    $superadmin = User::factory()->superadmin()->create(['name' => 'Hidden Root', 'email' => 'hidden-root@example.test']);
    $category = Category::factory()->create(['slug' => 'economy', 'description' => 'বাজার আর বাণিজ্য']);
    $reporter = Reporter::factory()->create(['name' => 'প্রতিবেদক ক']);
    News::factory()->published()->create(['category_id' => $category->id, 'reporter_id' => $reporter->id, 'user_id' => $superadmin->id]);

    $this->actingAs(User::factory()->admin()->create())->get('/economy')->assertOk()
        ->assertSee('বাজার আর বাণিজ্য')
        ->assertSee('প্রতিবেদক ক')
        ->assertSee('১টি রিপোর্ট')
        ->assertDontSee('Hidden Root')
        ->assertDontSee('hidden-root@example.test');
});

it('saves a category description from the admin panel', function () {
    $this->actingAs(User::factory()->onlineHead()->create())
        ->post('/admin/categories', ['name' => 'বিজ্ঞান', 'slug' => 'science', 'description' => 'গবেষণার খবর'])
        ->assertSessionHasNoErrors();

    expect(Category::query()->where('slug', 'science')->value('description'))->toBe('গবেষণার খবর');
});

it('previews another homepage layout on a developer machine without changing the setting', function () {
    News::factory()->published()->create();

    $this->get('/?layout=magazine')->assertOk()->assertSee('data-layout="magazine"', false);
    $this->get('/?layout=nonsense')->assertOk()->assertSee('data-layout="classic"', false);
    expect(setting('home_layout'))->toBe('classic');
});
