<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A story an editor pinned to a place in a section.
 *
 * @property int $id
 * @property int $home_section_id
 * @property int $news_id
 * @property int $position
 * @property Carbon|null $expires_at
 */
#[Fillable(['home_section_id', 'news_id', 'position', 'expires_at'])]
class HomePlacement extends Model
{
    /**
     * @param  Builder<HomePlacement>  $query
     */
    public function scopeCurrent(Builder $query): void
    {
        $query->where(fn (Builder $inner) => $inner->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    /**
     * @return BelongsTo<HomeSection, $this>
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(HomeSection::class, 'home_section_id');
    }

    /**
     * @return BelongsTo<News, $this>
     */
    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['position' => 'integer', 'expires_at' => 'datetime'];
    }
}
