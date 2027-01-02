<?php

declare(strict_types=1);

use App\Models\News;

/** @return list<string> */
function locationsIn(string $xml): array
{
    preg_match_all('#<loc>(.*?)</loc>#', (string) simplexml_load_string($xml)?->asXML(), $found);

    return $found[1];
}

beforeEach(fn () => $this->travelTo('2027-03-15 12:00'));

it('lists months, stories and other pages', function () {
    $old = News::factory()->published()->create(['published_at' => '2027-01-10 10:00'])->load('category');
    News::factory()->published()->create(['published_at' => now()->subHour()]);
    News::factory()->create();

    expect(locationsIn($this->get('/sitemap.xml')->assertOk()->getContent()))->toBe([
        url('sitemap-pages.xml'), url('sitemap-2027-03.xml'), url('sitemap-2027-01.xml'),
    ])
        ->and(locationsIn($this->get('/sitemap-2027-01.xml')->assertOk()->getContent()))->toBe([$old->url()])
        ->and(locationsIn($this->get('/sitemap-pages.xml')->assertOk()->getContent()))->toContain(route('category', $old->category->slug));

    $this->get('/sitemap-2027-02.xml')->assertNotFound();
});

it('keeps only the last two days in the news sitemap and adds a story when it is published', function () {
    News::factory()->published()->create(['published_at' => now()->subDays(3)]);

    expect(locationsIn($this->get('/news-sitemap.xml')->assertOk()->getContent()))->toBe([]);

    $fresh = News::factory()->published()->create(['title' => 'A & B', 'published_at' => now()->subMinute()])->load('category');
    $xml = $this->get('/news-sitemap.xml')->getContent();

    expect(locationsIn($xml))->toBe([$fresh->url()])->and($xml)->toContain('<news:title>A &amp; B</news:title>');
});
