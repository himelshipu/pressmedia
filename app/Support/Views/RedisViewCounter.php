<?php

declare(strict_types=1);

namespace App\Support\Views;

use App\Models\DailyView;
use App\Models\News;
use Illuminate\Support\Facades\Redis;

/**
 * Gathers counts in Redis, so a busy story does not write to the database on
 * every reading.
 */
class RedisViewCounter implements ViewCounter
{
    private const PENDING = 'views:pending';

    private const WRITING = 'views:writing';

    public function record(int $newsId): void
    {
        Redis::hincrby(self::PENDING, (string) $newsId, 1);
    }

    public function flush(): int
    {
        // A batch left by a run that died is written first.
        if (! Redis::exists(self::WRITING)) {
            if (! Redis::exists(self::PENDING)) {
                return 0;
            }

            Redis::rename(self::PENDING, self::WRITING);
        }

        /** @var array<int|string, int|string> $counts */
        $counts = Redis::hgetall(self::WRITING);

        foreach ($counts as $id => $count) {
            if (News::query()->published()->whereKey((int) $id)->toBase()->increment('views', (int) $count) > 0) {
                DailyView::add((int) $id, (int) $count);
            }
            // Forgotten one by one, so a rerun does not count it again.
            Redis::hdel(self::WRITING, (string) $id);
        }

        return count($counts);
    }
}
