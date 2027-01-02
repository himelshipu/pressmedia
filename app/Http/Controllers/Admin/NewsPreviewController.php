<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Front\FrontController;
use App\Models\Category;
use App\Models\Media;
use App\Models\News;
use App\Models\NewsBody;
use App\Models\Reporter;
use App\Models\Tag;
use App\Support\ArticleBody;
use App\Support\BodySanitizer;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Shows the unsaved form as the public story page. Nothing is written.
 */
class NewsPreviewController extends FrontController
{
    public function __invoke(Request $request, BodySanitizer $sanitizer, ?News $news = null): View
    {
        $data = $request->validate([
            'shoulder' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'sub_title' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:'.BodySanitizer::MAX_LENGTH],
            'category_id' => ['nullable', 'integer'],
            'reporter_id' => ['nullable', 'integer'],
            'byline_text' => ['nullable', 'string', 'max:100'],
            'thumbnail_id' => ['nullable', 'integer'],
            'thumbnail_caption' => ['nullable', 'string', 'max:255'],
            'tags' => ['array', 'max:20'],
            'tags.*' => ['nullable', 'string', 'max:100'],
            'is_live' => ['nullable', 'boolean'],
        ]);

        $item = new News([
            'shoulder' => $data['shoulder'] ?? null,
            'title' => $data['title'] ?? __('news.untitled'),
            'sub_title' => $data['sub_title'] ?? null,
            'byline_text' => $data['byline_text'] ?? null,
            'thumbnail_caption' => $data['thumbnail_caption'] ?? null,
            'reporter_id' => $data['reporter_id'] ?? null,
            'is_live' => (bool) ($data['is_live'] ?? false),
        ]);
        $item->id = $news->id ?? 0;
        $item->published_at = $news->published_at ?? now();
        $item->updated_at = $item->published_at;

        $category = Category::query()->with('parent:id,name,slug')->find((int) ($data['category_id'] ?? 0))
            ?? Category::query()->with('parent:id,name,slug')->orderBy('sort_order')->firstOrFail();
        $item->category_id = $category->id;

        $names = array_filter($data['tags'] ?? []);
        $known = Tag::query()->whereIn('name', $names)->get();
        $tags = $known->concat(collect($names)->diff($known->pluck('name'))->map(fn (string $name) => new Tag(['name' => $name, 'slug' => $name])));

        $body = $sanitizer->clean((string) ($data['body'] ?? ''));

        $item->setRelation('category', $category)
            ->setRelation('reporter', $item->reporter_id ? Reporter::query()->find($item->reporter_id) : null)
            ->setRelation('thumbnail', Media::query()->find($data['thumbnail_id'] ?? null))
            ->setRelation('body', new NewsBody(['body' => $body]))
            ->setRelation('tags', $tags)
            ->setRelation('event', null);

        return view('front.news.show', [
            'preview' => true,
            'news' => $item,
            'related' => $item->newCollection(),
            'sameCategory' => $item->newCollection(),
            'topCategory' => $category->parent ?? $category,
            'mostRead' => $this->mostRead(5),
            'updates' => null,
            'bodyParts' => ArticleBody::split(ArticleBody::embeds(ArticleBody::lazyImages($body))),
            'reportCount' => 0,
        ]);
    }
}
