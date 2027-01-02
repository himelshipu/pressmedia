<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\News;
use App\Notifications\BreakingNewsPush;
use App\Support\Push\Audience;
use App\Support\Push\Push;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;
use NotificationChannels\WebPush\PushSubscription;

/**
 * Send one batch, then queue the next. Small jobs stay inside the time limit
 * of shared hosting, and no device is sent the same story twice.
 */
class SendBreakingPush implements ShouldQueue
{
    use Queueable;

    public const BATCH = 200;

    public int $tries = 1;

    public function __construct(public readonly int $newsId, public readonly int $afterId = 0)
    {
    }

    public function handle(): void
    {
        $news = News::query()->select(['id', 'category_id', 'title', 'slug', 'status', 'published_at'])
            ->with('category:id,slug')
            ->find($this->newsId);

        // Withdrawn or deleted while waiting in the queue.
        if ($news === null || ! $news->isVisible() || ! Push::ready()) {
            return;
        }

        $batch = PushSubscription::query()->where('id', '>', $this->afterId)->orderBy('id')->limit(self::BATCH)->get();

        if ($batch->isEmpty()) {
            return;
        }

        Notification::sendNow(new Audience($batch), new BreakingNewsPush($news));

        if ($batch->count() === self::BATCH) {
            self::dispatch($this->newsId, (int) $batch->last()->getKey());
        }
    }
}
