<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\ContentCache;
use App\Support\Snapshot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

abstract class FrontController extends Controller
{
    /**
     * Headlines for the sidebar.
     *
     * @param  array<int|string>  $except
     * @return Collection<int, News>
     */
    protected function latest(int $limit = 6, array $except = []): Collection
    {
        return News::query()->forList()->whereKeyNot($except)->limit($limit)->get();
    }

    /**
     * The most viewed of the last month, for the sidebar.
     *
     * @param  list<int>  $categoryIds  every category when empty
     * @return Collection<int, News>
     */
    protected function mostRead(int $limit, array $categoryIds = []): Collection
    {
        $shots = app(ContentCache::class)->remember(
            "most-read.{$limit}.".implode('-', $categoryIds),
            (int) config('pressmedia.cache.seconds'),
            fn (): array => Snapshot::ofMany(News::query()->forList()
                ->where('published_at', '>=', now()->subMonth())
                ->when($categoryIds !== [], fn (Builder $query) => $query->whereIn('category_id', $categoryIds))
                ->reorder()
                ->orderByDesc('views')
                ->orderByDesc('published_at')
                ->limit($limit)
                ->get()),
        );

        /** @var Collection<int, News> $news */
        $news = Snapshot::restoreMany($shots);

        return $news;
    }
}
