<?php

declare(strict_types=1);

namespace App\Support\Home\Resolvers;

use App\Models\HomeSection;
use Illuminate\Database\Eloquent\Builder;

/**
 * A special event's stories, hidden once the event is over.
 */
class EventResolver extends SectionResolver
{
    protected function isShown(HomeSection $section): bool
    {
        return feature('events') && $section->event?->state() === 'ongoing';
    }

    protected function source(Builder $query, HomeSection $section): void
    {
        $query->where('event_id', $section->event_id);
    }
}
