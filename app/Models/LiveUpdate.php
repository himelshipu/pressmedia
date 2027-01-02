<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One entry on a live story. Plain text, so nothing needs cleaning. Readers are
 * never told which account wrote it.
 *
 * @property int $id
 * @property int $news_id
 * @property string|null $title
 * @property string $content
 * @property Carbon $created_at
 */
#[Fillable(['title', 'content'])]
class LiveUpdate extends Model
{
    public const UPDATED_AT = null;
}
