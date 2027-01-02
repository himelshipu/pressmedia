<?php

declare(strict_types=1);

use App\Models\Ad;
use App\Models\Media;
use App\Models\News;
use App\Models\User;

function readerPage(): string
{
    $news = News::factory()->published()->create()->load('category');

    return $news->url();
}

it('lets only an Admin manage adverts', function () {
    $this->actingAs(User::factory()->onlineHead()->create())->get('/admin/ads')->assertForbidden();
    $this->actingAs(User::factory()->create())->get('/admin/ads/create')->assertForbidden();

    User::factory()->superadmin()->create(['name' => 'Hidden Person', 'email' => 'hidden@example.com']);
    $this->actingAs(User::factory()->admin()->create())->get('/admin/ads')->assertOk()
        ->assertDontSee('Hidden Person')->assertDontSee('hidden@example.com');
});

it('saves a picture advert and shows it between its dates only', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->post('/admin/ads', [
        'name' => 'Sponsor', 'position' => 'header', 'type' => 'image', 'image_id' => Media::factory()->create()->id,
        'link' => 'https://example.com/offer', 'starts_at' => now()->addHour()->format('Y-m-d\TH:i'),
        'ends_at' => now()->addDay()->format('Y-m-d\TH:i'), 'is_active' => '1',
    ])->assertRedirect('/admin/ads');

    $address = readerPage();
    $this->get($address)->assertDontSee('https://example.com/offer');

    $this->travel(2)->hours();
    $this->get($address)->assertSee('https://example.com/offer')->assertSee('rel="sponsored noopener"', false);

    $this->travel(2)->days();
    $this->get($address)->assertDontSee('https://example.com/offer');
});

it('keeps only the publisher and unit of AdSense code', function () {
    Ad::factory()->create(['code' => '<script>alert("x")</script><ins data-ad-client="ca-pub-1234567890" data-ad-slot="9876543210"></ins>']);

    $this->get(readerPage())
        ->assertSee('data-ad-client="ca-pub-1234567890"', false)
        ->assertSee('data-ad-slot="9876543210"', false)
        ->assertDontSee('alert(', false);
});

it('rejects code that is not an AdSense unit and a link that is not a web address', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->post('/admin/ads', ['name' => 'a', 'position' => 'header', 'type' => 'adsense', 'code' => '<script>alert(1)</script>'])
        ->assertSessionHasErrors('code');
    $this->post('/admin/ads', ['name' => 'a', 'position' => 'header', 'type' => 'image', 'link' => 'javascript:alert(1)'])
        ->assertSessionHasErrors(['image_id', 'link']);

    expect(Ad::query()->count())->toBe(0);
});

it('leaves no empty box on a live site', function () {
    $this->get(readerPage())->assertDontSee('adbox', false);
});
