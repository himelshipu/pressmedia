<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\News;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class TagController extends FrontController
{
    public function __invoke(string $slug): View
    {
        $tag = Tag::query()->where('slug', $slug)->firstOrFail();
        $news = News::query()->forList()
            ->whereHas('tags', fn (Builder $query) => $query->whereKey($tag->id))
            ->simplePaginate(15);

        return view('front.tag', [
            'tag' => $tag,
            'news' => $news,
            'latest' => $this->latest(6, $news->getCollection()->modelKeys()),
        ]);
    }
}
