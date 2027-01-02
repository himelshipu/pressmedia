<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Models\Category;
use App\Models\News;
use App\Models\Page;
use App\Models\SpecialEvent;
use App\Support\ContentCache;
use App\Support\Snapshot;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\View\View;

/**
 * What the header and footer of every public page need.
 */
class SiteChrome
{
    public function __construct(private readonly ContentCache $cache)
    {
    }

    public function compose(View $view): void
    {
        $chrome = $this->cache->remember('chrome', (int) config('pressmedia.cache.seconds'), fn (): array => [
            'menu' => Snapshot::ofMany($this->menu()),
            'breaking' => Snapshot::ofMany(News::query()->published()
                ->with('category:id,slug')
                ->where('is_breaking', true)
                ->where('published_at', '>=', now()->subDay())
                ->latest('published_at')
                ->limit(8)
                ->get(['id', 'category_id', 'title', 'slug'])),
            'sitePages' => Snapshot::ofMany(Page::query()->filled()->orderBy('id')->get(['id', 'title', 'slug'])),
            'activeEvent' => feature('events')
                ? Snapshot::ofMany(SpecialEvent::query()->where('is_active', true)->latest('id')->limit(1)->get(['id', 'name', 'slug']))
                : [],
        ]);

        $view->with([
            'menu' => Snapshot::restoreMany($chrome['menu']),
            'breaking' => Snapshot::restoreMany($chrome['breaking']),
            'sitePages' => Snapshot::restoreMany($chrome['sitePages']),
            'activeEvent' => Snapshot::restoreMany($chrome['activeEvent'])->first(),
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
