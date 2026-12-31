<?php

declare(strict_types=1);

it('shows the holding page in Bangla', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('lang="bn"', false)
        ->assertSee(__('site.coming_soon.title', locale: 'bn'));
});

it('shows the Bangla font preview', function () {
    $this->get(route('dev.preview'))
        ->assertOk()
        ->assertSee(__('preview.conjuncts', locale: 'bn'));
});

it('shows the admin preview in English and keeps it out of search engines', function () {
    $this->get(route('dev.preview.admin'))
        ->assertOk()
        ->assertSee('lang="en"', false)
        ->assertSee(__('preview.title', locale: 'en'))
        ->assertSee('noindex, nofollow', false);
});
