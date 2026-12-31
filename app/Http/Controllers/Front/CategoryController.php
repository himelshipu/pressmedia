<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\Category;
use App\Models\News;
use Illuminate\View\View;

class CategoryController extends FrontController
{
    public function __invoke(string $category): View
    {
        $current = Category::query()->where('slug', $category)->where('is_active', true)->with('parent')->firstOrFail();
        $top = $current->parent ?? $current;
        $children = $top->children()->where('is_active', true)->get();

        $ids = $current->parent_id === null ? [$current->id, ...$children->modelKeys()] : [$current->id];
        $news = News::query()->forList()->whereIn('category_id', $ids)->simplePaginate(15);

        return view('front.category', [
            'category' => $current,
            'top' => $top,
            'children' => $children,
            'news' => $news,
            'latest' => $this->latest(6, $news->getCollection()->modelKeys()),
        ]);
    }
}
