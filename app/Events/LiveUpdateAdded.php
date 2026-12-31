<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\News;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * A live story received a new update. Dispatched from the live module (T7.1).
 */
class LiveUpdateAdded
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly News $news)
    {
    }
}
