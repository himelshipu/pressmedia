<?php

declare(strict_types=1);

namespace App\Support\Views;

use App\Models\DailyView;
use App\Models\News;

/**
 * Adds straight to the row. The base query leaves "updated_at" alone.
 */
class DatabaseViewCounter implements ViewCounter
{
    public function record(int $newsId): void
    {
        if (News::query()->published()->whereKey($newsId)->toBase()->increment('views') > 0) {
            DailyView::add($newsId, 1);
        }
    }

    public function flush(): int
    {
        return 0;
    }
}
