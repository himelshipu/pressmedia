<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\News;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchiveController extends FrontController
{
    /**
     * The date picker submits here.
     */
    public function index(Request $request): RedirectResponse
    {
        $date = $this->parse((string) $request->query('date')) ?? CarbonImmutable::today();

        return redirect()->route('archive.date', $date->format('Y-m-d'));
    }

    public function show(string $date): View
    {
        $day = $this->parse($date);
        abort_if($day === null || $day->isAfter(CarbonImmutable::today()), 404);

        $news = News::query()->forList()
            ->whereBetween('published_at', [$day->startOfDay(), $day->endOfDay()])
            ->simplePaginate(20);

        return view('front.archive', [
            'day' => $day,
            'news' => $news,
            'latest' => $this->latest(6, $news->getCollection()->modelKeys()),
        ]);
    }

    private function parse(string $date): ?CarbonImmutable
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parts) !== 1
            || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            return null;
        }

        return CarbonImmutable::create((int) $parts[1], (int) $parts[2], (int) $parts[3]);
    }
}
