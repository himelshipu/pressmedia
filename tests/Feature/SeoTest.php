<?php

declare(strict_types=1);

use App\Models\News;
use App\Models\Reporter;
use App\Models\User;

/** @return array<int, array<string, mixed>> */
function schemaOf(string $html): array
{
    preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $found);

    return json_decode($found[1] ?? '{}', true)['@graph'] ?? [];
}

it('describes a news page', function () {
    $news = News::factory()->published()->create(['title' => 'A </script> headline', 'reporter_id' => Reporter::factory()->create(['name' => 'Rina'])->id])->load('category');

    $html = $this->get($news->url())->assertOk()
        ->assertSee('<link rel="canonical" href="'.$news->url().'">', false)
        ->assertSee('property="og:type" content="article"', false)
        ->getContent();

    [$article, $crumbs] = schemaOf($html);

    expect($article['@type'])->toBe('NewsArticle')
        ->and($article['headline'])->toBe('A </script> headline')
        ->and($article['author']['name'])->toBe('Rina')
        ->and($crumbs['@type'])->toBe('BreadcrumbList')
        ->and($crumbs['itemListElement'])->toHaveCount(2);
});

it('never names the account that published', function () {
    $hidden = User::factory()->superadmin()->create(['name' => 'Hidden Person', 'email' => 'hidden@example.com']);
    $news = News::factory()->published()->create(['user_id' => $hidden->id])->load('category');

    $this->get($news->url())->assertOk()->assertDontSee('Hidden Person')->assertDontSee('hidden@example.com');
});

it('describes the paper on the front page and keeps the page number in the address', function () {
    News::factory()->published()->create();
    $category = News::query()->with('category')->firstOrFail()->category;

    $this->get(route('category', $category->slug).'?page=2')
        ->assertSee('<link rel="canonical" href="'.route('category', $category->slug).'?page=2">', false);
});

it('serves robots.txt with this site\'s sitemap', function () {
    $this->get('/robots.txt')->assertOk()
        ->assertSee('Disallow: /admin')
        ->assertSee('Sitemap: '.url('sitemap.xml'));
});
