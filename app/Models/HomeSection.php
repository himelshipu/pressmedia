<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SectionType;
use Database\Factories\HomeSectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One block of the homepage.
 *
 * @property int $id
 * @property SectionType $type
 * @property string|null $title
 * @property int|null $category_id
 * @property int|null $event_id
 * @property int $items
 * @property string|null $style
 * @property int $sort_order
 * @property bool $is_active
 */
#[Fillable(['type', 'title', 'category_id', 'event_id', 'items', 'style', 'sort_order', 'is_active'])]
class HomeSection extends Model
{
    /** @use HasFactory<HomeSectionFactory> */
    use HasFactory;

    public const MIN_ITEMS = 3;

    public const MAX_ITEMS = 12;

    /**
     * Its own title, else what it shows.
     */
    public function heading(): string
    {
        return $this->title ?: match ($this->type) {
            SectionType::Category => (string) $this->category?->name,
            SectionType::Event => (string) $this->event?->name,
            default => (string) __('site.section_titles.'.$this->type->value),
        };
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<SpecialEvent, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(SpecialEvent::class, 'event_id');
    }

    /**
     * @return HasMany<HomePlacement, $this>
     */
    public function placements(): HasMany
    {
        return $this->hasMany(HomePlacement::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['type' => SectionType::class, 'items' => 'integer', 'sort_order' => 'integer', 'is_active' => 'boolean'];
    }
}
