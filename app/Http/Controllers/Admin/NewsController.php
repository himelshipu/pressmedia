<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Events\NewsDeleted;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\Category;
use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\Media;
use App\Models\News;
use App\Models\Reporter;
use App\Models\SpecialEvent;
use App\Models\User;
use App\Support\Like;
use App\Support\NewsWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function __construct(private readonly NewsWriter $writer)
    {
    }

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'category' => $request->integer('category') ?: null,
            'status' => $request->string('status')->value(),
            'date' => $this->date($request->string('date')->value()),
        ];

        $news = News::query()
            ->select(['id', 'category_id', 'reporter_id', 'byline_text', 'user_id', 'thumbnail_id', 'title', 'status', 'published_at', 'updated_at', 'is_breaking', 'is_lead'])
            ->with(['category:id,name', 'reporter:id,name', 'thumbnail:id,path,sizes', 'user:id,name,role'])
            ->when($filters['search'] !== '', fn ($query) => $query->where('title', 'like', Like::contains($filters['search'])))
            ->when($filters['category'], fn ($query, $id) => $query->whereIn(
                'category_id',
                Category::query()->select('id')->where('id', $id)->orWhere('parent_id', $id),
            ))
            ->when($filters['status'] === 'draft', fn ($query) => $query->where('status', 'draft'))
            ->when($filters['status'] === 'published', fn ($query) => $query->published())
            ->when($filters['status'] === 'scheduled', fn ($query) => $query->scheduled())
            ->when($filters['date'], fn ($query, Carbon $date) => $query->whereBetween('published_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()]))
            ->orderByDesc('id')
            ->simplePaginate(20)
            ->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
            'filters' => $filters,
            'categories' => Category::options(),
            // Only what is still waiting for somebody.
            'counts' => [
                'draft' => News::query()->where('status', 'draft')->count(),
                'scheduled' => News::query()->scheduled()->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return $this->form(new News());
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        return $this->persist($request, new News());
    }

    public function edit(News $news): View
    {
        return $this->form($news);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        return $this->persist($request, $news);
    }

    public function destroy(News $news): RedirectResponse
    {
        $news->delete();
        NewsDeleted::dispatch($news);

        return redirect()->route('admin.news.index')->with('status', __('news.deleted'));
    }

    private function persist(NewsRequest $request, News $news): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        /** @var 'save'|'publish'|'unpublish' $action */
        $action = $request->validated('action');

        $this->writer->save($news, $request->validated(), $action, $user);

        return redirect()->route('admin.news.edit', $news)->with('status', __('news.saved_as.'.$news->state()));
    }

    private function form(News $news): View
    {
        $news->loadMissing(['body', 'tags:id,name', 'thumbnail']);
        $thumbnailId = session()->getOldInput('thumbnail_id', $news->thumbnail_id);

        return view('admin.news.form', [
            'news' => $news,
            'categories' => Category::options(),
            'reporters' => Reporter::query()
                ->where('is_active', true)
                ->when($news->reporter_id, fn ($query, $id) => $query->orWhere('id', $id))
                ->orderBy('name')
                ->pluck('name', 'id'),
            'events' => feature('events')
                ? SpecialEvent::query()
                    ->ongoing()
                    ->when($news->event_id, fn ($query, $id) => $query->orWhere('id', $id))
                    ->orderBy('name')
                    ->pluck('name', 'id')
                : null,
            'pin' => $news->exists ? HomePlacement::query()->current()->where('news_id', $news->id)->first() : null,
            // Headings are what the editor knows the sections by.
            'pinSections' => HomeSection::query()
                ->with(['category:id,name', 'event:id,name'])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->mapWithKeys(fn (HomeSection $section) => [$section->id => $section->heading()]),
            'thumbnail' => $thumbnailId ? Media::query()->find((int) $thumbnailId) : null,
        ]);
    }

    private function date(string $value): ?Carbon
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? Carbon::parse($value) : null;
    }
}
