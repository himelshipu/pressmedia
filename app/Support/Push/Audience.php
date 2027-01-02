<?php

declare(strict_types=1);

namespace App\Support\Push;

use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use NotificationChannels\WebPush\PushSubscription;

/**
 * A batch of subscribed devices, notified together.
 */
class Audience
{
    use Notifiable;

    /**
     * @param  Collection<int, PushSubscription>  $subscriptions
     */
    public function __construct(public readonly Collection $subscriptions)
    {
    }

    /**
     * @return Collection<int, PushSubscription>
     */
    public function routeNotificationForWebPush(): Collection
    {
        return $this->subscriptions;
    }
}
