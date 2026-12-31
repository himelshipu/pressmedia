<?php

declare(strict_types=1);

namespace App\Support\Home\Resolvers;

use App\Models\HomeSection;
use Illuminate\Database\Eloquent\Builder;

/**
 * Most viewed among the stories of the last day or week. Views are counted from
 * T5.2 on; until then this is simply the newest.
 */
class MostReadResolver extends SectionResolver
{
    protected function source(Builder $query, HomeSection $section): void
    {
        $query->where('published_at', '>=', $section->style === 'week' ? now()->subWeek() : now()->subDay())
            ->reorder()
            ->orderByDesc('views')
            ->orderByDesc('published_at');
    }
}
