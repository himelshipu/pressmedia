<?php

declare(strict_types=1);

use App\Models\User;
use App\Support\Settings;

it('describes the admin as an installable app named after the site', function () {
    app(Settings::class)->set('site_name', 'Sample Paper');

    $this->get('/admin.webmanifest')->assertOk()
        ->assertHeader('Content-Type', 'application/manifest+json')
        ->assertJson(['name' => 'Sample Paper', 'start_url' => '/admin', 'scope' => '/admin', 'display' => 'standalone']);
});

it('draws square icons before any favicon is uploaded', function (int $size) {
    $png = $this->get("/app-icon-{$size}.png")->assertOk()->assertHeader('Content-Type', 'image/png')->getContent();

    expect(getimagesizefromstring($png))->toMatchArray([0 => $size, 1 => $size]);
})->with([180, 192, 512]);

it('draws no other size', function () {
    $this->get('/app-icon-4000.png')->assertNotFound();
});

it('links the manifest from the admin only', function () {
    User::factory()->superadmin()->create(['name' => 'Hidden Root', 'email' => 'root@example.test']);

    $this->get('/admin/login')->assertSee('admin.webmanifest', false);
    $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertSee('admin.webmanifest', false);
    $this->get('/admin.webmanifest')->assertDontSee('Hidden Root')->assertDontSee('root@example.test');
    $this->get('/search')->assertDontSee('admin.webmanifest', false);
});
