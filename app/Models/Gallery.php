<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\GalleryType;
use Database\Factories\GalleryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A set of videos or an album of photos. "items" holds {youtube, caption} for
 * videos and {media, caption} for photos, in the order shown.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property GalleryType $type
 * @property int|null $cover_id
 * @property list<array{youtube?: string, media?: int, caption: string}> $items
 * @property Carbon|null $published_at
 */
#[Fillable(['title', 'slug', 'type', 'cover_id', 'items', 'published_at'])]
class Gallery extends Model
{
    /** @use HasFactory<GalleryFactory> */
    use HasFactory;

    /**
     * @param  Builder<Gallery>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /**
     * What a list of galleries needs, newest first.
     *
     * @param  Builder<Gallery>  $query
     */
    public function scopeForList(Builder $query, GalleryType $type): void
    {
        $query->published()
            ->where('type', $type->value)
            ->select(['id', 'title', 'slug', 'type', 'cover_id', 'items', 'published_at'])
            ->with('cover')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function url(): string
    {
        return route($this->type->route().'.show', $this->slug);
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['type' => GalleryType::class, 'items' => 'array', 'published_at' => 'datetime', 'cover_id' => 'integer'];
    }
}
