<?php

declare(strict_types=1);

namespace App\Support\Home\Resolvers;

use App\Models\Category;
use App\Models\HomeSection;
use Illuminate\Database\Eloquent\Builder;

/**
 * A category together with its sub-categories.
 */
class CategoryResolver extends SectionResolver
{
    protected function isShown(HomeSection $section): bool
    {
        return (bool) $section->category?->is_active;
    }

    protected function source(Builder $query, HomeSection $section): void
    {
        $query->whereIn(
            'category_id',
            Category::query()->select('id')->where('id', $section->category_id)->orWhere('parent_id', $section->category_id),
        );
    }
}
