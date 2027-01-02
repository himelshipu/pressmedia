<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Events\BreakingPushRequested;
use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\Push\Push;
use Illuminate\Http\RedirectResponse;

/**
 * The "Send notification" button of the dashboard. A story goes out only once;
 * the listener claims it before queueing.
 */
class BreakingPushController extends Controller
{
    public function __invoke(News $news): RedirectResponse
    {
        $sendable = Push::ready() && $news->is_breaking && $news->isVisible()
            && $news->published_at?->gte(now()->subDay())
            && News::query()->whereKey($news->id)->whereNull('pushed_at')->exists();

        if (! $sendable) {
            return back()->withErrors(['push' => __('admin.dashboard.push_refused')]);
        }

        BreakingPushRequested::dispatch($news);

        return back()->with('status', __('admin.dashboard.push_queued'));
    }
}
