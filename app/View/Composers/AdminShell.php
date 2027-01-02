<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Models\News;
use Illuminate\View\View;

/**
 * The two marks in the sidebar: drafts waiting and whether something is live.
 */
class AdminShell
{
    public function compose(View $view): void
    {
        $view->with([
            'draftsWaiting' => News::query()->where('status', 'draft')->count(),
            'liveRunning' => feature('live') && News::query()->published()->where('is_live', true)->exists(),
        ]);
    }
}
