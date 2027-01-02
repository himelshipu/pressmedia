<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\HomepageChanged;
use App\Events\LiveUpdateAdded;
use App\Events\NewsDeleted;
use App\Events\NewsPublished;
use App\Events\NewsUpdated;
use App\Events\SettingsChanged;
use App\Jobs\PurgeCloudflare;
use App\Models\News;

/**
 * Tells Cloudflare which pages are out of date. Does nothing on a site without
 * Cloudflare credentials.
 */
class PurgeEdgeCache
{
    public function handle(NewsPublished|NewsUpdated|NewsDeleted|LiveUpdateAdded|HomepageChanged|SettingsChanged $event): void
    {
        if (! PurgeCloudflare::isConfigured()) {
            return;
        }

        // A setting shows on every page.
        if ($event instanceof SettingsChanged) {
            PurgeCloudflare::dispatch([]);

            return;
        }

        PurgeCloudflare::dispatch($event instanceof HomepageChanged ? [route('home')] : $this->pagesOf($event->news));
    }

    /**
     * @return list<string>
     */
    private function pagesOf(News $news): array
    {
        $news->loadMissing('category.parent');
        $category = $news->category;

        return array_values(array_filter([
            route('home'),
            $news->url(),
            $news->is_live ? route('live', $news->id) : null,
            $category ? route('category', $category->slug) : null,
            $category?->parent ? route('category', $category->parent->slug) : null,
        ]));
    }
}
