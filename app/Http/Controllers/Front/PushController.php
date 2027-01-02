<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Requests\Front\PushSubscriptionRequest;
use App\Support\Push\Push;
use Illuminate\Http\Response;
use NotificationChannels\WebPush\PushSubscription;

/**
 * A reader's device asking for, or giving up, breaking news alerts.
 */
class PushController extends FrontController
{
    public function store(PushSubscriptionRequest $request): Response
    {
        abort_unless(Push::ready(), 404);

        PushSubscription::query()->updateOrCreate(
            ['endpoint' => $request->string('endpoint')->value()],
            [
                'public_key' => $request->string('keys.p256dh')->value(),
                'auth_token' => $request->string('keys.auth')->value(),
                'content_encoding' => 'aes128gcm',
            ],
        );

        return response()->noContent();
    }

    public function destroy(PushSubscriptionRequest $request): Response
    {
        PushSubscription::query()->where('endpoint', $request->string('endpoint')->value())->delete();

        return response()->noContent();
    }
}
