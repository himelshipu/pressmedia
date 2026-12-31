<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Models\Category;
use App\Models\News;
use App\Models\Page;
use App\Models\SpecialEvent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\View\View;

/**
 * What the header and footer of every public page need.
 */
class SiteChrome
{
    public function compose(View $view): void
    {
        $view->with([
            'menu' => $this->menu(),
            'breaking' => News::query()->published()
                ->with('category:id,slug')
                ->where('is_breaking', true)
                ->where('published_at', '>=', now()->subDay())
                ->latest('published_at')
                ->limit(8)
                ->get(['id', 'category_id', 'title', 'slug']),
            'sitePages' => Page::query()->filled()->orderBy('id')->get(['id', 'title', 'slug']),
            'activeEvent' => feature('events')
                ? SpecialEvent::query()->where('is_active', true)->latest('id')->first(['id', 'name', 'slug'])
                : null,
        ]);
    }

    /**
     * @return Collection<int, Category>
     */
    private function menu(): Collection
    {
        return Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => fn (Relation $query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'parent_id']);
    }
}
