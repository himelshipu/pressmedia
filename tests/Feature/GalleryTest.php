<?php

declare(strict_types=1);

use App\Enums\SectionType;
use App\Models\Gallery;
use App\Models\HomeSection;
use App\Models\Media;
use App\Models\News;
use App\Models\User;
use App\Support\Settings;

beforeEach(function () {
    app(Settings::class)->set('features', ['video' => true, 'photos' => true]);
    $this->writer = User::factory()->create();
});

it('saves a video gallery from pasted links and shows it without loading YouTube', function () {
    $this->actingAs($this->writer)->post('/admin/galleries', [
        'type' => 'video', 'title' => 'বৈশাখী মেলা', 'slug' => 'fair', 'is_published' => '1',
        'videos' => "https://www.youtube.com/watch?v=abcdefghij1 | প্রথম পর্ব\nhttps://youtu.be/abcdefghij2?t=5",
    ])->assertRedirect('/admin/galleries?type=video');

    expect(Gallery::query()->sole()->items)->toBe([
        ['youtube' => 'abcdefghij1', 'caption' => 'প্রথম পর্ব'],
        ['youtube' => 'abcdefghij2', 'caption' => ''],
    ]);

    $this->get('/videos')->assertOk()->assertSee('বৈশাখী মেলা');
    $this->get('/videos/fair')->assertOk()->assertSee('প্রথম পর্ব')
        ->assertSee('youtube-nocookie.com/embed/abcdefghij1', false)
        ->assertSee('<template x-if="playing">', false);
});

it('refuses links that are not YouTube videos', function (string $links) {
    $this->actingAs($this->writer)->post('/admin/galleries', ['type' => 'video', 'title' => 'x', 'videos' => $links])
        ->assertSessionHasErrors('videos');
})->with([
    'https://example.com/watch?v=abcdefghij1',
    'https://youtube.com.example.com/watch?v=abcdefghij1',
    'javascript:alert(1)',
    "https://youtu.be/abcdefghij1\nnot a link",
]);

it('saves an album in order and takes its first photo as the cover', function () {
    [$first, $second] = Media::factory()->count(2)->create()->all();

    $this->actingAs($this->writer)->post('/admin/galleries', [
        'type' => 'photo', 'title' => 'অ্যালবাম', 'is_published' => '1',
        'photos' => [['media' => $second->id, 'caption' => 'আগে'], ['media' => $first->id, 'caption' => 'পরে']],
    ])->assertRedirect();

    $gallery = Gallery::query()->sole();

    expect($gallery->cover_id)->toBe($second->id)->and($gallery->slug)->not->toBeEmpty();
    $this->get('/photos/'.$gallery->slug)->assertOk()->assertSeeInOrder(['আগে', 'পরে']);
});

it('keeps drafts, and the wrong kind, off the site', function () {
    Gallery::factory()->create(['slug' => 'draft', 'published_at' => null]);
    Gallery::factory()->create(['slug' => 'video-one']);

    $this->get('/videos/draft')->assertNotFound();
    $this->get('/photos/video-one')->assertNotFound();
});

it('does not exist while a feature is off', function () {
    $gallery = Gallery::factory()->create();
    app(Settings::class)->set('features', ['video' => false, 'photos' => false]);

    $this->get('/videos')->assertNotFound();
    $this->get('/photos')->assertNotFound();
    $this->actingAs($this->writer)->get('/admin/galleries')->assertNotFound();
    $this->get("/admin/galleries/{$gallery->id}/edit")->assertNotFound();
});

it('lets only those who may delete news delete a gallery', function () {
    $gallery = Gallery::factory()->create();

    $this->actingAs($this->writer)->delete("/admin/galleries/{$gallery->id}")->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->delete("/admin/galleries/{$gallery->id}")->assertRedirect();

    expect(Gallery::query()->count())->toBe(0);
});

it('opens its admin pages and hides the superadmin there', function () {
    User::factory()->superadmin()->create(['name' => 'Hidden Root', 'email' => 'root@example.test']);
    $gallery = Gallery::factory()->create();
    $this->actingAs(User::factory()->admin()->create());

    foreach (['/admin/galleries', '/admin/galleries/create?type=photo', '/admin/galleries/create?type=video', "/admin/galleries/{$gallery->id}/edit"] as $page) {
        $this->get($page)->assertOk()->assertDontSee('Hidden Root')->assertDontSee('root@example.test');
    }
});

it('shows the newest videos in a homepage section', function () {
    News::factory()->published()->create();
    Gallery::factory()->create(['title' => 'হোমের ভিডিও']);
    HomeSection::factory()->create(['type' => SectionType::Video, 'items' => 4, 'category_id' => null]);

    $this->get('/')->assertOk()->assertSee('হোমের ভিডিও');

    app(Settings::class)->set('features', ['video' => false]);
    $this->get('/')->assertDontSee('হোমের ভিডিও');
});

it('lists galleries in the sitemap and the menu', function () {
    Gallery::factory()->create(['slug' => 'mapped']);

    $this->get('/sitemap-pages.xml')->assertSee('/videos/mapped');
    $this->get('/videos')->assertSee('href="/photos"', false);
});
