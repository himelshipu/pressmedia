<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\News;
use App\Models\Page;
use App\Support\BanglaDate;
use App\Support\Settings;
use Carbon\CarbonImmutable;

it('writes dates the Bangla way', function () {
    $date = CarbonImmutable::parse('2026-12-31 10:15');

    expect(BanglaDate::full($date))->toBe('বৃহস্পতিবার, ৩১ ডিসেম্বর ২০২৬')
        ->and(BanglaDate::dateTime($date))->toBe('৩১ ডিসেম্বর ২০২৬, ১০:১৫')
        ->and(BanglaDate::bongabdo($date))->toBe('১৬ পৌষ ১৪৩৩');
});

it('follows the Bangladeshi calendar at its edges', function (string $date, string $expected) {
    expect(BanglaDate::bongabdo(CarbonImmutable::parse($date)))->toBe($expected);
})->with([
    ['2026-04-14', '১ বৈশাখ ১৪৩৩'],
    ['2026-04-13', '৩০ চৈত্র ১৪৩২'],
    ['2027-02-14', '১ ফাল্গুন ১৪৩৩'],
    ['2028-03-14', '৩০ ফাল্গুন ১৪৩৪'],
    ['2028-03-15', '১ চৈত্র ১৪৩৪'],
    ['2026-12-16', '১ পৌষ ১৪৩৩'],
]);

it('says how long ago something happened', function () {
    $this->travelTo('2026-12-31 12:00');

    expect(BanglaDate::ago(now()->subMinutes(25)))->toBe('২৫ মিনিট আগে')
        ->and(BanglaDate::ago(now()->subHours(3)))->toBe('৩ ঘণ্টা আগে')
        ->and(BanglaDate::ago(now()->subDays(2)))->toBe('২৯ ডিসেম্বর ২০২৬');
});

it('shows the menu, breaking line and footer around the latest news', function () {
    $category = Category::factory()->create(['name' => 'অর্থনীতি', 'slug' => 'economy']);
    Category::factory()->create(['name' => 'লুকানো বিভাগ', 'is_active' => false]);
    News::factory()->published()->create(['title' => 'জরুরি খবর', 'category_id' => $category->id, 'is_breaking' => true]);
    Page::query()->create(['title' => 'আমাদের কথা', 'slug' => 'about', 'body' => '<p>x</p>']);
    Page::query()->create(['title' => 'খালি পাতা', 'slug' => 'empty']);
    app(Settings::class)->set('editor_name', 'নমুনা সম্পাদক');

    // The homepage takes its breaking line from a section; other pages always have it.
    $this->get('/economy')
        ->assertOk()
        ->assertSee('অর্থনীতি')
        ->assertSee('ব্রেকিং')
        ->assertSee('জরুরি খবর')
        ->assertSee('আমাদের কথা')
        ->assertSee('নমুনা সম্পাদক')
        ->assertDontSee('লুকানো বিভাগ')
        ->assertDontSee('খালি পাতা');
});

it('leaves the admin panel and installer where they were', function () {
    $this->get('/admin/login')->assertOk();
    $this->get('/up')->assertOk();
});
