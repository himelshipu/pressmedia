<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AdPosition;
use App\Enums\AdType;
use Database\Factories\AdFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property AdPosition $position
 * @property AdType $type
 * @property string|null $code
 * @property int|null $image_id
 * @property string|null $link
 * @property Carbon|null $starts_at
 * @property Carbon|null $ends_at
 * @property bool $is_active
 */
#[Fillable(['name', 'position', 'type', 'code', 'image_id', 'link', 'starts_at', 'ends_at', 'is_active'])]
class Ad extends Model
{
    /** @use HasFactory<AdFactory> */
    use HasFactory;

    /**
     * The publisher and unit of a pasted AdSense snippet. Only these two are
     * ever used, so nothing else that was pasted can run on the site.
     *
     * @return array{client: string, slot: string}|null
     */
    public static function adSenseUnit(?string $code): ?array
    {
        if (preg_match('/data-ad-client\s*=\s*["\'](ca-pub-\d{6,20})["\']/', (string) $code, $client) !== 1
            || preg_match('/data-ad-slot\s*=\s*["\'](\d{6,20})["\']/', (string) $code, $slot) !== 1) {
            return null;
        }

        return ['client' => $client[1], 'slot' => $slot[1]];
    }

    /**
     * @return 'off'|'upcoming'|'running'|'ended'
     */
    public function state(): string
    {
        return match (true) {
            ! $this->is_active => 'off',
            $this->starts_at !== null && $this->starts_at->isFuture() => 'upcoming',
            $this->ends_at !== null && $this->ends_at->isPast() => 'ended',
            default => 'running',
        };
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => AdPosition::class,
            'type' => AdType::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
