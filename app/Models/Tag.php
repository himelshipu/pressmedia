<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Slug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 */
#[Fillable(['name', 'slug'])]
class Tag extends Model
{
    public $timestamps = false;

    /**
     * The tag with this name, created if new.
     */
    public static function named(string $name): self
    {
        $name = trim((string) preg_replace('/\s+/u', ' ', $name));

        return self::query()->where('name', $name)->first()
            ?? self::query()->create(['name' => $name, 'slug' => Slug::unique(self::query(), Slug::make($name, 'tag'))]);
    }
}
