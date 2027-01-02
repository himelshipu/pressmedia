<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\HomepageChanged;
use App\Events\LiveUpdateAdded;
use App\Events\NewsDeleted;
use App\Events\NewsPublished;
use App\Events\NewsUpdated;
use App\Events\SettingsChanged;
use App\Support\ContentCache;

/**
 * Anything readers see may have changed. Running twice is harmless.
 */
class FlushContentCache
{
    public function __construct(private readonly ContentCache $cache)
    {
    }

    public function handle(NewsPublished|NewsUpdated|NewsDeleted|LiveUpdateAdded|HomepageChanged|SettingsChanged $event): void
    {
        $this->cache->flush();
    }
}
