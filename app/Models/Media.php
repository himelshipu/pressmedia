<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * An uploaded picture. "path" is the large WebP made at upload time; "sizes"
 * fills in once the smaller copies are generated.
 *
 * @property int $id
 * @property string $path
 * @property array<int|string, string>|null $sizes
 * @property int $width
 * @property int $height
 * @property string|null $alt
 * @property int|null $uploaded_by
 */
#[Fillable(['path', 'sizes', 'width', 'height', 'alt', 'uploaded_by'])]
class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory;

    public const LARGE = 1200;

    /** Widths generated in the background. */
    public const SMALLER = [800, 400, 150];

    /** Key of the social sharing picture among the sizes. */
    public const SOCIAL = 'social';

    protected $table = 'media';

    /**
     * URL of the given width, or of the large file while that is not ready.
     */
    public function url(int $width = self::LARGE): string
    {
        return Storage::disk('public')->url($this->sizes[$width] ?? $this->path);
    }

    /**
     * The stored widths for the browser to choose from; empty until the smaller
     * copies exist.
     */
    public function srcset(): string
    {
        $entries = [];

        foreach ([...array_reverse(self::SMALLER), self::LARGE] as $width) {
            if (isset($this->sizes[$width])) {
                // A small original is never enlarged, so it is no wider than itself.
                $entries[min($width, $this->width)] = $this->url($width).' '.min($width, $this->width).'w';
            }
        }

        return count($entries) > 1 ? implode(', ', $entries) : '';
    }

    /**
     * The 1200×630 picture social networks ask for, or the large one.
     */
    public function socialUrl(): string
    {
        return Storage::disk('public')->url($this->sizes[self::SOCIAL] ?? $this->path);
    }

    /**
     * What the admin panel's picker needs. Never includes the uploader.
     *
     * @return array{id: int, url: string, thumb: string, alt: string}
     */
    public function toPicker(): array
    {
        return ['id' => $this->id, 'url' => $this->url(), 'thumb' => $this->url(400), 'alt' => $this->alt ?? ''];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['sizes' => 'array', 'width' => 'integer', 'height' => 'integer'];
    }
}
