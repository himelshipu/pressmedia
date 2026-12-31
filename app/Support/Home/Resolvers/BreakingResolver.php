<?php

declare(strict_types=1);

namespace App\Support\Home\Resolvers;

use App\Models\HomeSection;
use Illuminate\Database\Eloquent\Builder;

/**
 * Only breaking news of the last day; nothing else may stand in for it.
 */
class BreakingResolver extends SectionResolver
{
    protected function source(Builder $query, HomeSection $section): void
    {
        $query->where('is_breaking', true)->where('published_at', '>=', now()->subDay());
    }
}
