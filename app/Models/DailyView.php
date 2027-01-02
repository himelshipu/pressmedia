<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $news_id
 * @property string $day "Y-m-d"
 * @property int $views
 */
class DailyView extends Model
{
    use MassPrunable;

    /** Days kept; the longest report looks back thirty. */
    private const KEEP_DAYS = 90;

    public $timestamps = false;

    protected $table = 'news_daily_views';

    /**
     * Add readings to a story's count for today.
     */
    public static function add(int $newsId, int $count): void
    {
        $day = now()->toDateString();
        $today = static::query()->where('news_id', $newsId)->where('day', $day)->toBase();

        if ((clone $today)->increment('views', $count) > 0) {
            return;
        }

        // Somebody else may create the row first, so insert nothing into it and add.
        static::query()->insertOrIgnore(['news_id' => $newsId, 'day' => $day, 'views' => 0]);
        $today->increment('views', $count);
    }

    /**
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::query()->where('day', '<', now()->subDays(self::KEEP_DAYS)->toDateString());
    }
}
