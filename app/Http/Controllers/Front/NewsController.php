<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\Category;
use App\Models\News;
use App\Support\ArticleBody;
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

        // "The same category" means its whole family, so a small sub-category is not left bare.
        $top = $item->category->parent ?? $item->category;
        $family = Category::query()->where('id', $top->id)->orWhere('parent_id', $top->id)->pluck('id')->all();

        $related = $this->related($item, $family);
        $shown = [$item->id, ...$related->modelKeys()];

        return view('front.news.show', [
            'news' => $item,
            'related' => $related,
            'topCategory' => $top,
            'mostRead' => $this->mostRead(5),
            'updates' => $item->is_live && feature('live') ? $item->liveUpdates()->limit(100)->get() : null,
            'bodyParts' => ArticleBody::split(ArticleBody::embeds(ArticleBody::lazyImages((string) $item->body?->body))),
            'reportCount' => $item->reporter_id === null ? 0 : News::query()->published()->where('reporter_id', $item->reporter_id)->count(),
            'sameCategory' => News::query()->forList()
                ->whereIn('category_id', $family)
                ->whereKeyNot($shown)
                ->limit(3)
                ->get(),
        ]);
    }

    /**
     * Stories sharing a tag first, then the newest of the same category.
     *
     * @param  array<int, mixed>  $family
     * @return Collection<int, News>
     */
    private function related(News $news, array $family, int $limit = 4): Collection
    {
        $tagIds = $news->tags->modelKeys();

        $related = $tagIds === [] ? new Collection() : News::query()->forList()
            ->whereKeyNot($news->id)
            ->whereHas('tags', fn (Builder $query) => $query->whereKey($tagIds))
            ->limit($limit)
            ->get();

        if ($related->count() < $limit) {
            $related = $related->concat(News::query()->forList()
                ->whereIn('category_id', $family)
                ->whereKeyNot([$news->id, ...$related->modelKeys()])
                ->limit($limit - $related->count())
                ->get());
        }

        return $related;
    }
}
