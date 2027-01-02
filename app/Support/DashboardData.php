<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\Role;
use App\Models\HomePlacement;
use App\Models\News;
use App\Models\User;
use App\Support\Push\Push;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use NotificationChannels\WebPush\PushSubscription;

/**
 * The numbers and reminders of the first page of the admin.
 */
class DashboardData
{
    /** A pin that ends this soon is worth a reminder. */
    private const PIN_HOURS = 3;

    public function __construct(private readonly Reports $reports)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function for(User $user): array
    {
        $today = now()->startOfDay();
        $month = $this->reports->daily(30);

        return [
            'publishedToday' => $this->publishedBetween($today, now())->count(),
            'publishedYesterday' => $this->publishedBetween($today->copy()->subDay(), $today->copy()->subSecond())->count(),
            'readersToday' => $month[now()->toDateString()],
            'readersLastWeek' => $month[now()->subWeek()->toDateString()],
            'draftCount' => $this->drafts()->count(),
            'oldDrafts' => $this->drafts()->where('created_at', '<', now()->subDay())->count(),
            'breakingCount' => News::query()->published()->where('is_breaking', true)->where('published_at', '>=', now()->subDay())->count(),
            'liveCount' => feature('live') ? News::query()->published()->where('is_live', true)->count() : 0,
            'charts' => [7 => array_slice($month, -7, null, true), 30 => $month],
            'mostRead' => $this->reports->stories(1, 5),
            'noPicture' => News::query()->published()->whereNull('thumbnail_id')->where('published_at', '>=', now()->subWeek())->count(),
            'endingPins' => $user->can('homepage.manage') ? $this->endingPins() : collect(),
            'team' => $this->team(),
            'push' => $this->push($user),
        ];
    }

    /**
     * @return Builder<News>
     */
    private function drafts(): Builder
    {
        return News::query()->where('status', 'draft');
    }

    /**
     * @return Builder<News>
     */
    private function publishedBetween(\DateTimeInterface $from, \DateTimeInterface $to): Builder
    {
        return News::query()->published()->whereBetween('published_at', [$from, $to]);
    }

    /**
     * @return Collection<int, HomePlacement>
     */
    private function endingPins(): Collection
    {
        return HomePlacement::query()
            ->whereBetween('expires_at', [now(), now()->addHours(self::PIN_HOURS)])
            ->with('section:id,type,title,category_id,event_id', 'section.category:id,name', 'section.event:id,title')
            ->orderBy('expires_at')
            ->limit(3)
            ->get()
            ->toBase();
    }

    /**
     * Who published what today. A Superadmin is never listed, even to themselves.
     *
     * @return Collection<int, array{name: string, role: string, count: int}>
     */
    private function team(): Collection
    {
        $counts = $this->publishedBetween(now()->startOfDay(), now())->whereNotNull('user_id')->pluck('user_id')->countBy();

        return User::query()
            ->select(['id', 'name', 'role'])
            ->whereIn('id', $counts->keys())
            ->where('role', '!=', Role::Superadmin->value)
            ->get()
            ->toBase()
            ->map(fn (User $member) => ['name' => $member->name, 'role' => $member->role->label(), 'count' => (int) $counts[$member->id]])
            ->sortByDesc('count')
            ->take(5)
            ->values();
    }

    /**
     * Null when the site cannot push or this person may not.
     *
     * @return array{readers: int, news: News|null, sent: bool}|null
     */
    private function push(User $user): ?array
    {
        if (! Push::ready() || ! $user->can('push.send')) {
            return null;
        }

        $news = News::query()->published()
            ->select(['id', 'title', 'pushed_at'])
            ->where('is_breaking', true)
            ->where('published_at', '>=', now()->subDay())
            ->orderByDesc('published_at')
            ->first();

        return [
            'readers' => PushSubscription::query()->count(),
            'news' => $news,
            'sent' => $news?->getAttribute('pushed_at') !== null,
        ];
    }
}
