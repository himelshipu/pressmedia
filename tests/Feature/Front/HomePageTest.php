<?php

declare(strict_types=1);

use App\Enums\SectionType;
use App\Models\Category;
use App\Models\HomeSection;
use App\Models\News;
use App\Support\Settings;

beforeEach(function () {
    $this->category = Category::factory()->create(['name' => 'খেলা', 'slug' => 'sports']);
    News::factory()->published()->count(6)->create(['category_id' => $this->category->id, 'is_breaking' => true]);

    foreach ([
        ['type' => SectionType::Breaking],
        ['type' => SectionType::Lead, 'items' => 3],
        ['type' => SectionType::Latest],
        ['type' => SectionType::MostRead],
        ['type' => SectionType::Category, 'category_id' => $this->category->id, 'style' => 'list'],
        ['type' => SectionType::Category, 'category_id' => $this->category->id, 'style' => 'grid'],
    ] as $order => $section) {
        HomeSection::factory()->create([...$section, 'sort_order' => $order]);
    }
});

it('draws the sections in every layout', function (string $layout) {
    app(Settings::class)->set('home_layout', $layout);

    $this->get('/')
        ->assertOk()
        ->assertSee('data-layout="'.$layout.'"', false)
        ->assertSee('ব্রেকিং')
        ->assertSee('সর্বশেষ')
        ->assertSee('সর্বাধিক পঠিত')
        ->assertSee(route('category', 'sports'));
})->with(['classic', 'magazine', 'modern']);

it('leaves a switched-off section out', function () {
    HomeSection::query()->where('type', SectionType::Breaking)->update(['is_active' => false]);

    $this->get('/')->assertOk()->assertDontSee('ticker-track');
});

it('still shows news when there are no sections', function () {
    HomeSection::query()->delete();

    $this->get('/')->assertOk()->assertSee(News::query()->first()->title);
});
