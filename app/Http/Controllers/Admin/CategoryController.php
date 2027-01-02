<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Events\HomepageChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Models\Category;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => Category::query()
            ->whereNull('parent_id')
            ->withCount('news')
            ->with(['children' => fn ($query) => $query->withCount('news')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()]);
    }

    public function create(): View
    {
        return $this->form(new Category(['is_active' => true]));
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $last = Category::query()->where('parent_id', $data['parent_id'] ?? null)->max('sort_order');

        Category::query()->create([...$data, 'sort_order' => (int) $last + 1]);
        HomepageChanged::dispatch();

        return redirect()->route('admin.categories.index')->with('status', __('categories.saved'));
    }

    public function edit(Category $category): View
    {
        return $this->form($category);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());
        HomepageChanged::dispatch();

        return redirect()->route('admin.categories.index')->with('status', __('categories.saved'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->with('error', __('categories.has_children'));
        }

        if (News::withTrashed()->where('category_id', $category->id)->exists()) {
            return back()->with('error', __('categories.has_news'));
        }

        $category->delete();
        HomepageChanged::dispatch();

        return redirect()->route('admin.categories.index')->with('status', __('categories.deleted'));
    }

    /**
     * New order of siblings, sent after dragging.
     */
    public function reorder(ReorderRequest $request): JsonResponse
    {
        /** @var list<int> $ids */
        $ids = array_map('intval', $request->validated('ids'));
        $categories = Category::query()->whereIn('id', $ids)->get(['id', 'parent_id']);

        abort_unless($categories->count() === count($ids) && $categories->pluck('parent_id')->unique()->count() === 1, 422);

        DB::transaction(function () use ($ids): void {
            foreach ($ids as $position => $id) {
                Category::query()->whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });
        HomepageChanged::dispatch();

        return response()->json(['ok' => true]);
    }

    private function form(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'parents' => Category::query()
                ->whereNull('parent_id')
                ->when($category->exists, fn ($query) => $query->whereKeyNot($category->id))
                ->orderBy('sort_order')
                ->pluck('name', 'id'),
        ]);
    }
}
