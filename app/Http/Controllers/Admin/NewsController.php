<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Events\NewsDeleted;
use App\Events\NewsUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Http\Requests\Admin\QuickPostRequest;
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
use Illuminate\Http\JsonResponse;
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
            'reporter' => $request->integer('reporter') ?: null,
            'status' => $request->string('status')->value(),
            'date' => $this->date($request->string('date')->value()),
        ];
        /** @var User $user */
        $user = $request->user();
        $trash = $filters['status'] === 'trash' && $user->can('news.delete');

        $news = News::query()
            ->select(['id', 'category_id', 'reporter_id', 'byline_text', 'user_id', 'thumbnail_id', 'title', 'slug', 'status', 'published_at', 'updated_at', 'deleted_at', 'views', 'is_breaking', 'is_lead', 'is_live'])
            ->with(['category:id,name,slug,parent_id', 'reporter:id,name', 'thumbnail:id,path,sizes', 'user:id,name,role'])
            ->withCount('liveUpdates')
            ->when($trash, fn ($query) => $query->onlyTrashed())
            // A headline, or who wrote it.
            ->when($filters['search'] !== '', fn ($query) => $query->where(function ($inner) use ($filters) {
                $like = Like::contains($filters['search']);
                $inner->where('title', 'like', $like)
                    ->orWhere('byline_text', 'like', $like)
                    ->orWhereIn('reporter_id', Reporter::query()->select('id')->where('name', 'like', $like));
            }))
            ->when($filters['category'], fn ($query, $id) => $query->whereIn(
                'category_id',
                Category::query()->select('id')->where('id', $id)->orWhere('parent_id', $id),
            ))
            ->when($filters['reporter'], fn ($query, $id) => $query->where('reporter_id', $id))
            ->when($filters['status'] === 'draft', fn ($query) => $query->where('status', 'draft'))
            ->when($filters['status'] === 'published', fn ($query) => $query->published())
            ->when($filters['status'] === 'scheduled', fn ($query) => $query->scheduled())
            ->when($filters['status'] === 'live', fn ($query) => $query->published()->where('is_live', true))
            ->when($filters['date'], fn ($query, Carbon $date) => $query->whereBetween('published_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()]))
            ->orderByDesc('id')
            ->simplePaginate(25)
            ->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
            'filters' => $filters,
            'trash' => $trash,
            'categories' => Category::options(),
            'reporters' => Reporter::query()->orderBy('name')->pluck('name', 'id'),
            'counts' => array_filter([
                '' => News::query()->count(),
                'published' => News::query()->published()->count(),
                'draft' => News::query()->where('status', 'draft')->count(),
                'scheduled' => News::query()->scheduled()->count(),
                'live' => feature('live') ? News::query()->published()->where('is_live', true)->count() : null,
            ], fn (?int $count) => $count !== null),
            'today' => News::query()->published()->where('published_at', '>=', now()->startOfDay())->count(),
        ]);
    }

    /** The short form for a phone. */
    public function quick(): View
    {
        // Categories in use lately come first; the rest wait behind "More".
        $recent = News::query()->select(['category_id'])->latest('id')->limit(100)->pluck('category_id')->countBy()->sortDesc()->keys();
        $categories = Category::query()->select(['id', 'name', 'sort_order'])->where('is_active', true)->orderBy('sort_order')->get()
            ->sortBy(fn (Category $category) => [($at = $recent->search($category->id)) === false ? PHP_INT_MAX : $at, $category->sort_order])
            ->pluck('name', 'id');

        return view('admin.news.quick', ['categories' => $categories]);
    }

    public function storeQuick(QuickPostRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        /** @var 'save'|'publish' $action */
        $action = $request->validated('action');
        $news = $this->writer->save(new News(), $request->validated(), $action, $user);

        return redirect()->route('admin.quick-post')->with('posted', ['id' => $news->id, 'state' => $news->state()]);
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

    public function restore(News $news): RedirectResponse
    {
        $news->restore();

        if ($news->isVisible()) {
            NewsUpdated::dispatch($news);
        }

        return back()->with('status', __('news.restored'));
    }

    public function forceDestroy(News $news): RedirectResponse
    {
        // Only what is already in the trash can be removed for good.
        abort_unless($news->trashed(), 404);
        $news->forceDelete();

        return back()->with('status', __('news.purged'));
    }

    private function persist(NewsRequest $request, News $news): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        /** @var 'save'|'publish'|'unpublish' $action */
        $action = $request->validated('action');

        $this->writer->save($news, $request->validated(), $action, $user);

        // "Make a photocard from this news" saves first, then opens the maker.
        if ($request->input('then') === 'photocard' && feature('photocard') && $user->can('photocards.create')) {
            return redirect()->route('admin.photocards.create', $news->id);
        }

        return redirect()->route('admin.news.edit', $news)->with('status', __('news.saved_as.'.$news->state()));
    }

    /** Published stories to point at from inside another one. */
    public function suggest(Request $request): JsonResponse
    {
        $term = $request->string('q')->trim()->value();

        return response()->json(News::query()->forList()
            ->when($term !== '', fn ($query) => $query->where('title', 'like', Like::contains($term)))
            ->limit(8)
            ->get()
            ->map(fn (News $news) => ['id' => $news->id, 'title' => $news->title, 'url' => $news->url(), 'thumb' => $news->thumbnail?->url(150)]));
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
                ->get(['id', 'name', 'photo']),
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
