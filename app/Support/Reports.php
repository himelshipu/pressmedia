<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\DailyView;
use App\Models\News;
use App\Models\Reporter;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Readings over the last few days, today included. Each row carries "period_views".
 * Accounts go through the User model, so hidden ones never appear.
 */
class Reports
{
    public function total(int $days): int
    {
        return (int) DailyView::query()->where('day', '>=', $this->from($days))->sum('views');
    }

    /**
     * @return Collection<int, News>
     */
    public function stories(int $days, int $limit = 20): Collection
    {
        return News::query()
            ->select(['id', 'category_id', 'title', 'published_at', 'views'])
            ->with('category:id,name')
            ->whereIn('id', DailyView::query()->select('news_id')->where('day', '>=', $this->from($days)))
            ->withSum(['dailyViews as period_views' => $this->within($days)], 'views')
            ->orderByDesc('period_views')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Reporters who published or were read in the period.
     *
     * @return Collection<int, Reporter>
     */
    public function reporters(int $days): Collection
    {
        return Reporter::query()
            ->select(['id', 'name', 'designation', 'photo'])
            ->whereIn('id', $this->activeStories($days)->select('reporter_id'))
            ->withSum(['dailyViews as period_views' => $this->within($days)], 'views')
            ->withCount(['news as period_stories' => $this->publishedWithin($days)])
            ->orderByDesc('period_views')
            ->orderBy('name')
            ->get();
    }

    /**
     * The people of the desk, by the stories they published.
     *
     * @return Collection<int, User>
     */
    public function accounts(int $days): Collection
    {
        return User::query()
            ->select(['id', 'name', 'role'])
            ->whereIn('id', $this->activeStories($days)->select('user_id'))
            ->withSum(['dailyViews as period_views' => $this->within($days)], 'views')
            ->withCount(['news as period_stories' => $this->publishedWithin($days)])
            ->orderByDesc('period_views')
            ->orderBy('name')
            ->get();
    }

    /**
     * Published in the period, or read in it.
     *
     * @return Builder<News>
     */
    private function activeStories(int $days): Builder
    {
        return News::query()->where(fn (Builder $query) => $query
            ->where($this->publishedWithin($days))
            ->orWhereIn('id', DailyView::query()->select('news_id')->where('day', '>=', $this->from($days))));
    }

    private function within(int $days): Closure
    {
        $from = $this->from($days);

        return fn (Builder $query) => $query->where('day', '>=', $from);
    }

    private function publishedWithin(int $days): Closure
    {
        $from = now()->subDays($days - 1)->startOfDay();

        return fn (Builder $query) => $query->where('status', 'published')->whereBetween('published_at', [$from, now()]);
    }

    private function from(int $days): string
    {
        return now()->subDays($days - 1)->toDateString();
    }
}
