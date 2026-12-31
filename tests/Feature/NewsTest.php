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
use App\Support\Features;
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
