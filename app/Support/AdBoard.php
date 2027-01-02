<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\AdPosition;
use App\Models\Ad;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Which advert fills a position now. The adverts that have not ended are cached
 * and their dates are checked on every reading, so they start and stop on time.
 */
class AdBoard
{
    /** @var Collection<int, Ad>|null */
    private ?Collection $ads = null;

    public function __construct(private readonly ContentCache $cache)
    {
    }

    /**
     * The one that started last wins.
     */
    public function for(AdPosition $position): ?Ad
    {
        return $this->ads()->first(fn (Ad $ad): bool => $ad->position === $position && $ad->state() === 'running');
    }

    /**
     * @return Collection<int, Ad>
     */
    private function ads(): Collection
    {
        if ($this->ads !== null) {
            return $this->ads;
        }

        $shots = $this->cache->remember('ads', (int) config('pressmedia.cache.seconds'), fn (): array => Snapshot::ofMany(
            Ad::query()
                ->with('image')
                ->where('is_active', true)
                ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
                ->orderByDesc('starts_at')
                ->orderByDesc('id')
                ->get(),
        ));

        /** @var Collection<int, Ad> $ads */
        $ads = Snapshot::restoreMany($shots);

        return $this->ads = $ads;
    }
}
