<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\News;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NewsController extends FrontController
{
    public function show(string $category, int $news, ?string $slug = null): View|RedirectResponse
    {
        $item = News::query()
            ->published()
            ->with([
                'category:id,name,slug,parent_id',
                'category.parent:id,name,slug',
                'reporter',
                'thumbnail',
                'body',
                'tags',
                'event:id,name,slug,is_active',
            ])
            ->findOrFail($news);

        // One story, one address.
        if ($category !== $item->category?->slug || (string) $slug !== (string) $item->slug) {
            return redirect()->to($item->url(), 301);
        }

        $related = $this->related($item);
        $shown = [$item->id, ...$related->modelKeys()];

        return view('front.news.show', [
            'news' => $item,
            'related' => $related,
            'latest' => $this->latest(5, $shown),
            'sameCategory' => News::query()->forList()
                ->where('category_id', $item->category_id)
                ->whereKeyNot($shown)
                ->limit(3)
                ->get(),
        ]);
    }

    /**
     * Stories sharing a tag first, then the newest of the same category.
     *
     * @return Collection<int, News>
     */
    private function related(News $news, int $limit = 4): Collection
    {
        $tagIds = $news->tags->modelKeys();

        $related = $tagIds === [] ? new Collection() : News::query()->forList()
            ->whereKeyNot($news->id)
            ->whereHas('tags', fn (Builder $query) => $query->whereKey($tagIds))
            ->limit($limit)
            ->get();

        if ($related->count() < $limit) {
            $related = $related->concat(News::query()->forList()
                ->where('category_id', $news->category_id)
                ->whereKeyNot([$news->id, ...$related->modelKeys()])
                ->limit($limit - $related->count())
                ->get());
        }

        return $related;
    }
}
