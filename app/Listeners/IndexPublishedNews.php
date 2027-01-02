<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\NewsPublished;

/**
 * A scheduled story goes out without its model being saved, so Scout's own
 * observer never sees it. Edits and deletions are the observer's job.
 * Running twice is harmless.
 */
class IndexPublishedNews
{
    public function handle(NewsPublished $event): void
    {
        $event->news->searchable();
    }
}
