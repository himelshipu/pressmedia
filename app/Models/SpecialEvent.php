<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SpecialEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A special coverage page (election, budget, world cup). Named to avoid
 * confusion with Laravel's events; the table is "events".
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property int|null $banner_id
 * @property string|null $description
 * @property string|null $color
 * @property Carbon $starts_at
 * @property Carbon|null $ends_at
 * @property bool $is_active
 */
#[Fillable(['name', 'slug', 'banner_id', 'description', 'color', 'starts_at', 'ends_at', 'is_active'])]
class SpecialEvent extends Model
{
    /** @use HasFactory<SpecialEventFactory> */
    use HasFactory;

    protected $table = 'events';

    /**
     * Running now.
     *
     * @param  Builder<SpecialEvent>  $query
     */
    public function scopeOngoing(Builder $query): void
    {
        $query->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where(fn (Builder $inner) => $inner->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    /**
     * @return 'off'|'upcoming'|'ongoing'|'ended'
     */
    public function state(): string
    {
        return match (true) {
            ! $this->is_active => 'off',
            $this->starts_at->isFuture() => 'upcoming',
            $this->ends_at !== null && $this->ends_at->isPast() => 'ended',
            default => 'ongoing',
        };
    }

    /**
     * @return HasMany<News, $this>
     */
    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'event_id');
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function banner(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'banner_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_active' => 'boolean'];
    }
}
