<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('prints the theme colour as the brand variable', function () {
    app(App\Support\Settings::class)->set('theme_color', '#aa2200');

    $this->get('/')->assertOk()
        ->assertSee('--brand: #aa2200;', false)
        ->assertSee('--brand-soft: color-mix', false);
});

it('keeps the shades of the design for the default colour', function () {
    $this->get('/')->assertOk()
        ->assertSee('--brand: #0b4f6c;', false)
        ->assertDontSee('--brand-soft: color-mix', false);
});
