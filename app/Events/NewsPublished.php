<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\News;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * An item became visible to readers, at once or at its scheduled time.
 */
class NewsPublished
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly News $news)
    {
    }
}
