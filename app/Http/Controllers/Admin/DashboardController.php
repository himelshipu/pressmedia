<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\Reports;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Reports $reports): View
    {
        $today = News::query()->published()->where('published_at', '>=', now()->startOfDay());
        $drafts = News::query()->where('status', 'draft');

        return view('admin.dashboard', [
            'publishedCount' => (clone $today)->count(),
            'draftCount' => (clone $drafts)->count(),
            'scheduledCount' => News::query()->scheduled()->count(),
            'viewsToday' => $reports->total(1),
            'published' => $today->select(['id', 'category_id', 'title', 'published_at'])->with('category:id,name')->orderByDesc('published_at')->limit(8)->get(),
            'drafts' => $drafts->select(['id', 'title', 'updated_at'])->orderByDesc('updated_at')->limit(8)->get(),
            'mostRead' => $reports->stories(1, 5),
        ]);
    }
}
