<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\News;
use App\Models\SpecialEvent;
use Illuminate\View\View;

class EventController extends FrontController
{
    /**
     * Ended events stay readable; upcoming and switched-off ones do not exist.
     */
    public function __invoke(string $slug): View
    {
        $event = SpecialEvent::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->with('banner')
            ->firstOrFail();

        $live = News::query()->forList()->where('event_id', $event->id)->where('is_live', true)->limit(5)->get();
        $news = News::query()->forList()->where('event_id', $event->id)->whereKeyNot($live->modelKeys())->simplePaginate(15);

        return view('front.event', [
            'event' => $event,
            'live' => $live,
            'news' => $news,
            'latest' => $this->latest(6, [...$live->modelKeys(), ...$news->getCollection()->modelKeys()]),
        ]);
    }
}
