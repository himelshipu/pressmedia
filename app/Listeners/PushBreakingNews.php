<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\BreakingPushRequested;
use App\Events\NewsPublished;
use App\Events\NewsUpdated;
use App\Jobs\SendBreakingPush;
use App\Models\News;
use App\Support\Push\Push;

/**
 * Tell subscribed readers about breaking news an editor chose to send, once per
 * story: when it goes out, or when a recent one is marked afterwards.
 */
class PushBreakingNews
{
    public function handle(NewsPublished|NewsUpdated|BreakingPushRequested $event): void
    {
        $news = $event->news;

        if (! $news->is_breaking || ! ($news->send_push || $event instanceof BreakingPushRequested) || ! $news->isVisible() || ! Push::ready()
            || $news->published_at?->lt(now()->subDay())) {
            return;
        }

        $claimed = News::query()->whereKey($news->getKey())->whereNull('pushed_at')
            ->toBase()->update(['pushed_at' => now()]);

        if ($claimed !== 0) {
            SendBreakingPush::dispatch($news->id);
        }
    }
}
