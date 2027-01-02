<?php

declare(strict_types=1);

namespace App\Support\Seo;

use App\Enums\GalleryType;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Page;
use App\Models\Reporter;
use App\Models\SpecialEvent;
use App\Support\ContentCache;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;

/**
 * The sitemap files, built when asked for and kept until content changes.
 */
class Sitemaps
{
    /** The most a single sitemap file may list. */
    private const LIMIT = 50000;

    /** What Google News accepts. */
    private const NEWS_LIMIT = 1000;

    public function __construct(private readonly ContentCache $cache)
    {
    }

    public function index(): string
    {
        return $this->keep('index', 3600, function (): string {
            $files = [route('sitemap.pages')];

            foreach ($this->months() as $month) {
                $files[] = route('sitemap.month', $month);
            }

            return view('sitemaps.index', ['files' => $files])->render();
        });
    }

    /**
     * Everything that is not a story.
     */
    public function pages(): string
    {
        return $this->keep('pages', 3600, function (): string {
            $addresses = [route('home')];

            foreach (Category::query()->where('is_active', true)->get(['id', 'slug']) as $category) {
                $addresses[] = route('category', $category->slug);
            }

            foreach (Reporter::query()->where('is_active', true)->get(['id', 'slug']) as $reporter) {
                $addresses[] = route('reporter', [$reporter->id, $reporter->slug]);
            }

            if (feature('events')) {
                foreach (SpecialEvent::query()->where('is_active', true)->where('starts_at', '<=', now())->get(['id', 'slug']) as $event) {
                    $addresses[] = route('event', $event->slug);
                }
            }

            foreach (GalleryType::cases() as $type) {
                if (! $type->enabled()) {
                    continue;
                }

                $addresses[] = route($type->route());

                foreach (Gallery::query()->published()->where('type', $type->value)->get(['id', 'slug', 'type']) as $gallery) {
                    $addresses[] = $gallery->url();
                }
            }

            foreach (Page::query()->filled()->get(['id', 'slug']) as $page) {
                $addresses[] = route('page', $page->slug);
            }

            return view('sitemaps.urls', ['urls' => array_map(fn (string $address): array => ['loc' => $address], $addresses)])->render();
        });
    }

    /**
     * Null when the month has no story.
     */
    public function month(string $month): ?string
    {
        if (! in_array($month, $this->months(), true)) {
            return null;
        }

        return $this->keep("month.{$month}", 3600, function () use ($month): string {
            $start = CarbonImmutable::parse($month.'-01');
            $news = $this->stories()
                ->whereBetween('published_at', [$start, $start->endOfMonth()])
                ->limit(self::LIMIT)
                ->get();

            return view('sitemaps.urls', ['urls' => $news->map(fn (News $item): array => [
                'loc' => $item->url(),
                'lastmod' => $item->updated_at?->max($item->published_at)->toIso8601String(),
            ])->all()])->render();
        });
    }

    /**
     * The stories of the last two days, in Google News form.
     */
    public function news(): string
    {
        return $this->keep('news', 300, fn (): string => view('sitemaps.news', [
            'news' => $this->stories()->where('published_at', '>=', now()->subHours(48))->limit(self::NEWS_LIMIT)->get(),
        ])->render());
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder<News>
     */
    private function stories(): \Illuminate\Database\Eloquent\Builder
    {
        return News::query()
            ->published()
            ->select(['id', 'category_id', 'slug', 'title', 'published_at', 'updated_at'])
            ->with('category:id,slug')
            ->orderByDesc('published_at');
    }

    /**
     * @return list<string> months with at least one story, newest first, as "2027-01"
     */
    private function months(): array
    {
        return $this->cache->remember('sitemap.months', 3600, function (): array {
            $first = News::query()->published()->min('published_at');
            $months = [];

            if ($first === null) {
                return $months;
            }

            $oldest = CarbonImmutable::instance(Carbon::parse($first))->startOfMonth();

            for ($month = CarbonImmutable::now()->startOfMonth(); $month->gte($oldest); $month = $month->subMonth()) {
                if (News::query()->published()->whereBetween('published_at', [$month, $month->endOfMonth()])->exists()) {
                    $months[] = $month->format('Y-m');
                }
            }

            return $months;
        });
    }

    /**
     * @param  \Closure(): string  $build
     */
    private function keep(string $key, int $seconds, \Closure $build): string
    {
        return $this->cache->remember("sitemap.{$key}", $seconds, $build);
    }
}
