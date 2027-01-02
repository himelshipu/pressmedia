<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\News;
use Illuminate\Http\Response;

/**
 * The list of updates on its own; an open page asks for it every minute.
 */
class LiveController extends FrontController
{
    /** Shorter than the refresh, so Cloudflare cannot hold an update back. */
    private const EDGE_SECONDS = 30;

    public function __invoke(int $news): Response
    {
        $item = News::query()->published()->where('is_live', true)->select(['id'])->findOrFail($news);

        return response()
            ->view('front.news.live-updates', ['updates' => $item->liveUpdates()->limit(100)->get()])
            ->header('Cache-Control', 'public, max-age=0, s-maxage='.self::EDGE_SECONDS);
    }
}
