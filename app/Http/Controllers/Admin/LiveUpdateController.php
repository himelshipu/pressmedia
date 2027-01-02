<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Events\LiveUpdateAdded;
use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LiveUpdateController extends Controller
{
    /** Every story that is running live. */
    public function stories(): View
    {
        return view('admin.news.live-index', [
            'stories' => News::query()->published()
                ->where('is_live', true)
                ->select(['id', 'title', 'published_at'])
                ->withCount('liveUpdates')
                ->orderByDesc('published_at')
                ->limit(30)
                ->get(),
        ]);
    }

    public function index(News $news): View
    {
        abort_unless($news->is_live, 404);

        return view('admin.news.live', [
            'news' => $news,
            'updates' => $news->liveUpdates()->simplePaginate(30),
        ]);
    }

    public function store(Request $request, News $news): RedirectResponse
    {
        abort_unless($news->is_live, 404);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
        ]);

        $update = $news->liveUpdates()->make($data);
        $update->setAttribute('user_id', $request->user()?->getAuthIdentifier());
        $update->save();

        $this->changed($news);

        return redirect()->route('admin.news.live', $news)->with('status', __('live.added'));
    }

    public function destroy(News $news, int $update): RedirectResponse
    {
        $news->liveUpdates()->findOrFail($update)->delete();
        $this->changed($news);

        return redirect()->route('admin.news.live', $news)->with('status', __('live.removed'));
    }

    private function changed(News $news): void
    {
        // The story's "last changed" time is what search engines are told.
        $news->newQuery()->whereKey($news->id)->toBase()->update(['updated_at' => now()]);
        LiveUpdateAdded::dispatch($news);
    }
}
