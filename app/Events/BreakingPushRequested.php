<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\News;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * An editor asked for a breaking story to be sent to subscribed readers.
 */
class BreakingPushRequested
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly News $news)
    {
    }
}
