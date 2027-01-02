<?php

declare(strict_types=1);

use App\Enums\NewsStatus;
use App\Events\NewsDeleted;
use App\Events\NewsPublished;
use App\Events\NewsUpdated;
use App\Models\Category;
use App\Models\News;
use App\Models\Reporter;
use App\Models\User;
use App\Support\BodySanitizer;
use App\Support\Features;
use App\Support\Settings;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    $this->category = Category::factory()->create();
    $this->editor = User::factory()->create();
    $this->actingAs($this->editor);
});

function newsData(array $changes = []): array
{
    return [
        'title' => 'নতুন বছরে রপ্তানি আয়', 'category_id' => test()->category->id,
        'body' => '<p>মূল লেখা</p>', 'action' => 'publish', ...$changes,
    ];
}

it('lets a sub-editor publish straight away', function () {
    Event::fake([NewsPublished::class]);

    $this->post('/admin/news', newsData(['tags' => ['রপ্তানি', 'অর্থনীতি']]))->assertRedirect();

    $news = News::query()->with('body', 'tags')->firstOrFail();
    expect($news->state())->toBe('published')
        ->and($news->user_id)->toBe($this->editor->id)
        ->and($news->body->body)->toBe('<p>মূল লেখা</p>')
        ->and($news->excerpt)->toBe('মূল লেখা')
        ->and($news->tags->pluck('name')->sort()->values()->all())->toBe(collect(['অর্থনীতি', 'রপ্তানি'])->sort()->values()->all());
    Event::assertDispatchedTimes(NewsPublished::class, 1);
});

it('does not let a sub-editor delete, but lets an online head', function () {
    Event::fake([NewsDeleted::class]);
    $news = News::factory()->published()->create();

    $this->delete("/admin/news/{$news->id}")->assertForbidden();
    $this->get("/admin/news/{$news->id}/edit")->assertOk()->assertDontSee('Delete this news');

    $this->actingAs(User::factory()->onlineHead()->create());
    $this->delete("/admin/news/{$news->id}")->assertRedirect(route('admin.news.index'));

    $this->assertSoftDeleted($news);
    Event::assertDispatched(NewsDeleted::class);
});

it('publishes a scheduled item when its time comes, once', function () {
    Event::fake([NewsPublished::class]);

    $this->post('/admin/news', newsData(['published_at' => now()->addHours(2)->format('Y-m-d\TH:i')]))->assertRedirect();
    $news = News::query()->firstOrFail();

    expect($news->state())->toBe('scheduled')->and(News::query()->published()->count())->toBe(0);
    $this->artisan('news:publish-due');
    Event::assertNotDispatched(NewsPublished::class);

    $this->travel(3)->hours();
    $this->artisan('news:publish-due');
    $this->artisan('news:publish-due');

    expect(News::query()->published()->count())->toBe(1)->and($news->fresh()->state())->toBe('published');
    Event::assertDispatchedTimes(NewsPublished::class, 1);
});

it('keeps a draft private and allows an empty story', function () {
    $this->post('/admin/news', newsData(['action' => 'save', 'body' => '']))->assertSessionHasNoErrors();

    expect(News::query()->firstOrFail()->status)->toBe(NewsStatus::Draft)
        ->and(News::query()->published()->count())->toBe(0);
});

it('refuses to publish an empty story or to empty a published one', function () {
    $this->post('/admin/news', newsData(['body' => '<p> </p>']))->assertSessionHasErrors('body');

    $news = News::factory()->published()->create();
    $this->put("/admin/news/{$news->id}", newsData(['action' => 'save', 'body' => '']))->assertSessionHasErrors('body');
});

it('updates and withdraws a published item', function () {
    Event::fake([NewsPublished::class, NewsUpdated::class]);
    $news = News::factory()->published()->create(['user_id' => $this->editor->id]);
    $time = $news->published_at;

    $this->actingAs(User::factory()->create());
    $this->put("/admin/news/{$news->id}", newsData(['action' => 'save', 'title' => 'বদলানো']))->assertRedirect();

    $news->refresh();
    expect($news->title)->toBe('বদলানো')->and($news->state())->toBe('published')
        ->and($news->published_at->timestamp)->toBe($time->timestamp)
        ->and($news->user_id)->toBe($this->editor->id);

    $this->put("/admin/news/{$news->id}", newsData(['action' => 'unpublish']));
    expect($news->fresh()->state())->toBe('draft');
    Event::assertDispatchedTimes(NewsUpdated::class, 2);
    Event::assertNotDispatched(NewsPublished::class);
});

it('strips dangerous HTML before saving', function () {
    $this->post('/admin/news', newsData(['body' => '<p onclick="x()">ক<script>alert(1)</script></p><span>খ</span>'
        .'<a href="javascript:alert(1)">গ</a><a href="https://example.com">ঘ</a>'
        .'<img src="x" onerror="alert(1)"><img src="data:image/png;base64,AAAA"><iframe src="https://evil.test"></iframe>']));

    $body = News::query()->firstOrFail()->body->body;

    expect($body)->not->toContain('script')->not->toContain('onclick')->not->toContain('onerror')
        ->not->toContain('javascript:')->not->toContain('iframe')->not->toContain('data:')
        ->toContain('খ')->toContain('href="https://example.com"')->toContain('rel="noopener noreferrer"');
});

it('uses the reporter or a written byline, never both', function () {
    $reporter = Reporter::factory()->create();

    $this->post('/admin/news', newsData(['reporter_id' => $reporter->id, 'byline_text' => 'বগুড়া প্রতিনিধি']));

    expect(News::query()->firstOrFail()->byline_text)->toBeNull();
    $this->post('/admin/news', newsData(['reporter_id' => Reporter::factory()->create(['is_active' => false])->id]))
        ->assertSessionHasErrors('reporter_id');
});

it('offers the live box only when the feature is on', function () {
    $this->get('/admin/news/create')->assertOk()->assertDontSee('name="is_live"', false);

    app(Features::class)->set('live', true);
    $this->get('/admin/news/create')->assertSee('name="is_live"', false);
});

it('filters the list', function () {
    $child = Category::factory()->create(['parent_id' => $this->category->id]);
    News::factory()->published()->create(['title' => 'Alpha river', 'category_id' => $child->id]);
    News::factory()->create(['title' => 'Beta hill']);
    News::factory()->published()->create(['title' => 'Gamma later', 'published_at' => now()->addDay()]);

    $this->get('/admin/news?search=river')->assertSee('Alpha river')->assertDontSee('Beta hill');
    $this->get("/admin/news?category={$this->category->id}")->assertSee('Alpha river')->assertDontSee('Beta hill');
    $this->get('/admin/news?status=draft')->assertSee('Beta hill')->assertDontSee('Alpha river');
    $this->get('/admin/news?status=scheduled')->assertSee('Gamma later')->assertDontSee('Alpha river');
    $this->get('/admin/news?date='.now()->subHour()->format('Y-m-d'))->assertSee('Alpha river')->assertDontSee('Gamma later');
});

it('does not reveal a superadmin who published something', function () {
    $root = User::factory()->superadmin()->create(['name' => 'Hidden Provider']);
    $news = News::factory()->published()->create(['user_id' => $root->id]);

    $this->get('/admin/news')->assertOk()->assertDontSee('Hidden Provider');
    $this->get("/admin/news/{$news->id}/edit")->assertOk()->assertDontSee('Hidden Provider');
});

it('protects categories and reporters that have news', function () {
    $this->actingAs(User::factory()->onlineHead()->create());
    $reporter = Reporter::factory()->create();
    News::factory()->create(['category_id' => $this->category->id, 'reporter_id' => $reporter->id]);

    $this->delete("/admin/categories/{$this->category->id}")->assertSessionHas('error');
    $this->delete("/admin/reporters/{$reporter->id}")->assertSessionHas('error');
    expect($this->category->fresh())->not->toBeNull()->and($reporter->fresh())->not->toBeNull();
});

it('counts each list and finds a story by its reporter', function () {
    $reporter = Reporter::factory()->create(['name' => 'Field Person']);
    News::factory()->published()->create(['title' => 'Written by them', 'reporter_id' => $reporter->id]);
    News::factory()->create(['title' => 'Somebody else']);

    $this->actingAs(User::factory()->create())->get('/admin/news?search=Field')
        ->assertOk()->assertSee('Written by them')->assertDontSee('Somebody else')->assertSee('2 news')->assertDontSee('Trash');

    $this->get("/admin/news?reporter={$reporter->id}")->assertSee('Written by them')->assertDontSee('Somebody else');
});

it('keeps deleted news in the trash, to be restored or removed for good', function () {
    $news = News::factory()->published()->create(['title' => 'Thrown away']);
    $this->actingAs(User::factory()->admin()->create());

    $this->delete("/admin/news/{$news->id}");
    $this->get('/admin/news')->assertDontSee('Thrown away');
    $this->get('/admin/news?status=trash')->assertSee('Thrown away');
    $this->delete("/admin/news/{$news->id}/forever")->assertRedirect();
    expect(News::query()->withTrashed()->count())->toBe(0);

    $other = News::factory()->published()->create();
    $this->delete("/admin/news/{$other->id}/forever")->assertNotFound();
    $this->delete("/admin/news/{$other->id}");
    $this->post("/admin/news/{$other->id}/restore");
    expect($other->refresh()->trashed())->toBeFalse();
});

it('does not let a Sub-editor touch the trash', function () {
    $news = News::factory()->published()->create();
    $news->delete();
    $this->actingAs(User::factory()->create());

    $this->post("/admin/news/{$news->id}/restore")->assertForbidden();
    $this->delete("/admin/news/{$news->id}/forever")->assertForbidden();
});

it('previews the unsaved form as the public page without saving it', function () {
    $category = Category::factory()->create();
    $this->actingAs(User::factory()->create());

    $this->post('/admin/news-preview', [
        'title' => 'Not yet saved', 'category_id' => $category->id,
        'body' => '<p>Words</p><script>alert(1)</script>', 'tags' => ['fresh'],
    ])->assertOk()->assertSee('Not yet saved')->assertSee('Words')->assertSee('noindex', false)
        ->assertDontSee('alert(1)', false)->assertDontSee('data-view', false);

    expect(News::query()->count())->toBe(0);
});

it('shows a video and a related story placed in the text', function () {
    $other = News::factory()->published()->create(['title' => 'The earlier story']);
    $hidden = News::factory()->create(['title' => 'Unpublished story']);
    $news = News::factory()->published()->create();
    $news->body()->create(['body' => app(BodySanitizer::class)->clean(
        '<figure data-youtube="dQw4w9WgXcQ"><a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ">link</a></figure>'
        ."<figure data-related=\"{$other->id}\"><a href=\"/x\">old title</a></figure>"
        ."<figure data-related=\"{$hidden->id}\"><a href=\"/y\">Unpublished story</a></figure>"
        .'<figure data-youtube="&quot;&gt;x">nothing</figure>',
    )]);

    $this->get($news->load('category')->url())->assertOk()
        ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
        ->assertSee('The earlier story')->assertDontSee('old title')->assertDontSee('Unpublished story');
});

it('saves and goes on to the photocard', function () {
    config(['features.photocard' => true]);
    app(Settings::class)->set('features', ['photocard' => true]);
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->post('/admin/news', ['title' => 'For a card', 'category_id' => Category::factory()->create()->id, 'then' => 'photocard']);

    $response->assertRedirect('/admin/photocards/'.News::query()->sole()->id.'/create');
});

it('suggests only published stories for a link inside the text', function () {
    News::factory()->published()->create(['title' => 'Findable one']);
    News::factory()->create(['title' => 'Findable draft']);

    $this->actingAs(User::factory()->create())->getJson('/admin/news-suggestions?q=Findable')
        ->assertOk()->assertJsonCount(1)->assertJsonPath('0.title', 'Findable one');
});

it('posts quickly from a phone with the story as plain text', function () {
    $category = Category::factory()->create();
    $this->actingAs(User::factory()->create());

    $this->get('/admin/quick-post')->assertOk()->assertSee('Quick post')->assertSee($category->name);

    $this->post('/admin/quick-post', [
        'title' => 'From the field', 'category_id' => $category->id, 'action' => 'publish', 'is_breaking' => '1',
        'story' => "First line <b>\nsecond line\n\nNew paragraph",
    ])->assertSessionHasNoErrors()->assertRedirect(route('admin.quick-post'));

    $news = News::query()->sole();

    expect($news->state())->toBe('published')
        ->and($news->is_breaking)->toBeTrue()
        ->and($news->body->body)->toContain('<p>First line &lt;b&gt;<br')->toContain('<p>New paragraph</p>');

    $this->post('/admin/quick-post', ['title' => 'No story', 'category_id' => $category->id, 'action' => 'publish'])
        ->assertSessionHasErrors('body');
});
