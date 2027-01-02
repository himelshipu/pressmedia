<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\News;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class BreakingNewsPush extends Notification
{
    public function __construct(public readonly News $news)
    {
    }

    /**
     * @return list<class-string>
     */
    public function via(object $notifiable): array
    {
        return [WebPushChannel::class];
    }

    public function toWebPush(object $notifiable, Notification $notification): WebPushMessage
    {
        $message = (new WebPushMessage())
            ->title(site_name())
            ->body($this->news->title)
            ->tag('news-'.$this->news->id)
            ->data(['url' => $this->news->url()])
            // A phone that was off should not get stale "breaking" news.
            ->options(['TTL' => 6 * 3600, 'urgency' => 'high']);

        if ($icon = setting('favicon')) {
            $message->icon(Storage::disk('public')->url($icon));
        }

        return $message;
    }
}
