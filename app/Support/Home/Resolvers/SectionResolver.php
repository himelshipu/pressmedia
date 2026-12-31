<?php

declare(strict_types=1);

namespace App\Support\Home\Resolvers;

use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\News;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Finds the stories of one section: pinned ones sit at their positions and the
 * newest from the section's source fill every gap, so it is never left empty.
 */
class SectionResolver
{
    /**
     * @param  list<int>  $exclude  Already shown higher up the page.
     * @return Collection<int, News>
     */
    public function resolve(HomeSection $section, array $exclude = []): Collection
    {
        if (! $this->isShown($section)) {
            return new Collection();
        }

        $pinned = $this->pinned($section);
        $fill = $this->fill($section, $section->items, [...$exclude, ...array_column($pinned, 'id')]);
        $stories = [];

        for ($position = 1; $position <= $section->items; $position++) {
            $story = $pinned[$position] ?? $fill->shift();

            if ($story !== null) {
                $stories[] = $story;
            }
        }

        return new Collection($stories);
    }

    protected function isShown(HomeSection $section): bool
    {
        return true;
    }

    /**
     * Where unpinned places are filled from.
     *
     * @param  Builder<News>  $query
     */
    protected function source(Builder $query, HomeSection $section): void
    {
    }

    /**
     * @param  list<int>  $exclude
     * @return Collection<int, News>
     */
    protected function fill(HomeSection $section, int $limit, array $exclude): Collection
    {
        $query = News::query()->forList()->whereKeyNot($exclude);
        $this->source($query, $section);

        return $query->limit($limit)->get();
    }

    /**
     * Unexpired pins of readable stories, keyed by position.
     *
     * @return array<int, News>
     */
    private function pinned(HomeSection $section): array
    {
        /** @var array<int, int> $positions  news id => position */
        $positions = HomePlacement::query()
            ->current()
            ->where('home_section_id', $section->id)
            ->where('position', '<=', $section->items)
            ->pluck('position', 'news_id')
            ->all();

        if ($positions === []) {
            return [];
        }

        $pinned = [];

        foreach (News::query()->forList()->whereKey(array_keys($positions))->get() as $news) {
            $pinned[$positions[$news->id]] = $news;
        }

        return $pinned;
    }
}
