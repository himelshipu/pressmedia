<?php

declare(strict_types=1);

namespace App\Support\Home;

use App\Events\HomepageChanged;
use App\Models\HomePlacement;
use App\Models\News;

/**
 * A story is pinned in one place at a time, and a place holds one story.
 */
class Pins
{
    public function set(News $news, ?int $sectionId, int $position = 1, ?string $expiresAt = null): void
    {
        $existing = HomePlacement::query()->where('news_id', $news->id);

        if ($sectionId === null) {
            if ($existing->delete()) {
                HomepageChanged::dispatch();
            }

            return;
        }

        $existing->delete();
        HomePlacement::query()->updateOrCreate(
            ['home_section_id' => $sectionId, 'position' => $position],
            ['news_id' => $news->id, 'expires_at' => $expiresAt],
        );
        HomepageChanged::dispatch();
    }
}
