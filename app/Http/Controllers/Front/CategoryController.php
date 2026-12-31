<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\Category;
use App\Models\News;
use App\Models\Reporter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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
            'mostRead' => $this->mostRead(4, $ids),
            'reporters' => feature('reporters_page')
                ? Reporter::query()->withReportCount()->whereHas('news', fn (Builder $query) => $query->whereIn('category_id', $ids))->limit(2)->get()
                : new Collection(),
        ]);
    }
}
