<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Support\Like;
use App\Support\Slug;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        return view('admin.tags.index', [
            'search' => $search,
            'tags' => Tag::query()
                ->withCount('news')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', Like::contains($search)))
                ->orderBy('name')
                ->simplePaginate(30)
                ->withQueryString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:tags,name']]);
        Tag::named($data['name']);

        return redirect()->route('admin.tags.index')->with('status', __('categories.tag_saved'));
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('tags', 'name')->ignore($tag->id)]]);
        $tag->update([
            'name' => $data['name'],
            'slug' => Slug::unique(Tag::query(), Slug::make($data['name'], 'tag'), $tag->id),
        ]);

        return back()->with('status', __('categories.tag_saved'));
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return back()->with('status', __('categories.tag_deleted'));
    }

    /**
     * Suggestions while typing tags on the news form.
     */
    public function suggest(Request $request): JsonResponse
    {
        $search = $request->string('q')->trim()->value();

        return response()->json($search === '' ? [] : Tag::query()
            ->where('name', 'like', Like::contains($search))
            ->orderBy('name')
            ->limit(8)
            ->pluck('name'));
    }
}
