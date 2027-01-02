<?php

declare(strict_types=1);

use App\Models\News;
use App\Models\User;
use App\Support\Settings;

beforeEach(function () {
    app(Settings::class)->set('features', ['live' => true]);
    $this->news = News::factory()->published()->create(['is_live' => true])->load('category');
    $this->writer = User::factory()->create(['name' => 'Desk Writer']);
});

it('posts updates that readers see newest first, without the writer\'s name', function () {
    $this->actingAs($this->writer);
    $this->post("/admin/news/{$this->news->id}/live", ['content' => 'First thing'])->assertRedirect();
    $this->travel(5)->minutes();
    $this->post("/admin/news/{$this->news->id}/live", ['title' => 'Then', 'content' => '<b>Second</b> thing'])->assertRedirect();

    $this->get($this->news->url())->assertSeeInOrder(['Second', 'First thing'])
        ->assertSee('&lt;b&gt;Second', false)
        ->assertSee('liveBlogUpdate', false)
        ->assertDontSee('Desk Writer');

    $this->get("/live/{$this->news->id}")->assertOk()
        ->assertHeader('Cache-Control', 'max-age=0, public, s-maxage=30')
        ->assertSeeInOrder(['Then', 'First thing']);
});

it('removes an update', function () {
    $this->actingAs($this->writer)->post("/admin/news/{$this->news->id}/live", ['content' => 'Wrong one']);
    $id = $this->news->liveUpdates()->value('id');

    $this->delete("/admin/news/{$this->news->id}/live/{$id}")->assertRedirect();

    expect($this->news->liveUpdates()->count())->toBe(0);
});

it('does not exist while the feature is off or the story is not live', function () {
    $this->actingAs($this->writer);
    $plain = News::factory()->published()->create();

    $this->get("/admin/news/{$plain->id}/live")->assertNotFound();
    $this->get("/live/{$plain->id}")->assertNotFound();

    app(Settings::class)->set('features', ['live' => false]);
    $this->get("/admin/news/{$this->news->id}/live")->assertNotFound();
    $this->get("/live/{$this->news->id}")->assertNotFound();
});

it('never shows a hidden account', function () {
    User::factory()->superadmin()->create(['name' => 'Hidden Person', 'email' => 'hidden@example.com']);

    $this->actingAs($this->writer)->get("/admin/news/{$this->news->id}/live")->assertOk()
        ->assertDontSee('Hidden Person')->assertDontSee('hidden@example.com');
});
