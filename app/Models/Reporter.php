<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ReporterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * A byline with a public profile. Reporters never sign in.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $designation
 * @property string|null $photo
 * @property string|null $bio
 * @property string|null $facebook
 * @property string|null $twitter
 * @property string|null $email_public
 * @property bool $is_active
 * @property Carbon|null $created_at
 */
#[Fillable(['name', 'slug', 'designation', 'photo', 'bio', 'facebook', 'twitter', 'email_public', 'is_active'])]
class Reporter extends Model
{
    /** @use HasFactory<ReporterFactory> */
    use HasFactory;

    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
