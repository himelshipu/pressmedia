<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\News;
use App\Models\Page;
use App\Models\Reporter;
use App\Models\SpecialEvent;
use App\Models\Tag;
use App\Models\User;
use App\Support\Features;

// Every admin page of the content phase, as seen by the roles that must never
// learn that a Superadmin exists.

beforeEach(function () {
    $this->superadmin = User::factory()->superadmin()->create(['name' => 'Hidden Provider', 'email' => 'root@provider.test']);
    app(Features::class)->set('events', true);
});

it('keeps the superadmin out of every page', function (string $state) {
    $news = News::factory()->create(['user_id' => $this->superadmin->id]);
    $category = Category::factory()->create();
    $reporter = Reporter::factory()->create();
    $event = SpecialEvent::factory()->create();
    Tag::named('politics');
    $user = User::factory()->create();

    $this->actingAs(User::factory()->{$state}()->create());

    $pages = [
        '/admin', '/admin/news', '/admin/news/create', "/admin/news/{$news->id}/edit",
        '/admin/categories', '/admin/categories/create', "/admin/categories/{$category->id}/edit", '/admin/tags',
        '/admin/reporters', '/admin/reporters/create', "/admin/reporters/{$reporter->id}/edit",
        '/admin/events', '/admin/events/create', "/admin/events/{$event->id}/edit",
        '/admin/users', '/admin/users/create', "/admin/users/{$user->id}/edit",
        '/admin/media', '/admin/tag-suggestions?q=pol',
        '/admin/homepage', '/admin/homepage/create?type=latest',
    ];

    if ($state === 'admin') {
        $page = Page::query()->create(['title' => 'x', 'slug' => 'x']);
        array_push($pages, '/admin/pages', '/admin/pages/create', "/admin/pages/{$page->id}/edit");
    }

    foreach ($pages as $page) {
        $content = (string) $this->get($page)->assertOk()->getContent();

        expect($content)->not->toContain('Hidden Provider', 'root@provider.test', 'Superadmin', 'superadmin');
    }
})->with(['admin', 'onlineHead']);

it('answers 404 for the superadmin account itself', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get("/admin/users/{$this->superadmin->id}/edit")->assertNotFound();
    $this->put("/admin/users/{$this->superadmin->id}", [])->assertNotFound();
});

it('does not reveal it through a taken email address', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/admin/users', ['name' => 'x', 'email' => 'root@provider.test', 'role' => 'admin', 'password' => 'secret-pass-1', 'password_confirmation' => 'secret-pass-1'])
        ->assertSessionHasErrors(['email' => __('users.email_unavailable')]);
});
