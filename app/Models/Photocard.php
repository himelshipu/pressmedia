<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * A picture made for social networks. Who made it is kept but never shown.
 *
 * @property int $id
 * @property int $news_id
 * @property string $image
 * @property string $template
 * @property Carbon $created_at
 */
#[Fillable(['news_id', 'image', 'template'])]
class Photocard extends Model
{
    public const TEMPLATES = ['photo', 'split', 'headline'];

    public function url(): string
    {
        return Storage::disk('public')->url($this->image);
    }

    /**
     * @return BelongsTo<News, $this>
     */
    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class);
    }
}
