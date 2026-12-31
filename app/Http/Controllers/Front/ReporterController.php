<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\News;
use App\Models\Reporter;
use App\Support\ContentCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReporterController extends FrontController
{
    public function index(): View
    {
        return view('front.reporters.index', [
            'reporters' => Reporter::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->simplePaginate(24, ['id', 'name', 'slug', 'designation', 'photo']),
        ]);
    }

    /**
     * Stays online after a reporter leaves; only the list drops them.
     */
    public function show(ContentCache $cache, int $reporter, ?string $slug = null): View|RedirectResponse
    {
        $person = Reporter::query()->findOrFail($reporter);

        if ((string) $slug !== $person->slug) {
            return redirect()->route('reporter', [$person->id, $person->slug], 301);
        }

        $news = News::query()->forList()->where('reporter_id', $person->id)->simplePaginate(15);

        return view('front.reporters.show', [
            'reporter' => $person,
            'news' => $news,
            'total' => $cache->remember(
                "reporter.{$person->id}.total",
                3600,
                fn (): int => News::query()->published()->where('reporter_id', $person->id)->count()
            ),
            'latest' => $this->latest(6, $news->getCollection()->modelKeys()),
        ]);
    }
}
