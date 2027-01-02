<?php

declare(strict_types=1);

namespace App\Support\Views;

use App\Models\News;

/**
 * Adds straight to the row. The base query leaves "updated_at" alone.
 */
class DatabaseViewCounter implements ViewCounter
{
    public function record(int $newsId): void
    {
        News::query()->published()->whereKey($newsId)->toBase()->increment('views');
    }

    public function flush(): int
    {
        return 0;
    }
}
