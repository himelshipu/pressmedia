<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\BodySanitizer;
use App\Support\ContentCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::query()->orderBy('id')->simplePaginate(30, ['id', 'title', 'slug', 'updated_at']),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', ['page' => new Page()]);
    }

    public function store(PageRequest $request, BodySanitizer $sanitizer, ContentCache $cache): RedirectResponse
    {
        Page::query()->create($request->attributesForSaving($sanitizer));
        $cache->flush();

        return redirect()->route('admin.pages.index')->with('status', __('pages.saved'));
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', ['page' => $page]);
    }

    public function update(PageRequest $request, Page $page, BodySanitizer $sanitizer, ContentCache $cache): RedirectResponse
    {
        $page->update($request->attributesForSaving($sanitizer));
        $cache->flush();

        return redirect()->route('admin.pages.index')->with('status', __('pages.saved'));
    }

    public function destroy(Page $page, ContentCache $cache): RedirectResponse
    {
        $page->delete();
        $cache->flush();

        return redirect()->route('admin.pages.index')->with('status', __('pages.deleted'));
    }
}
