<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A fixed page such as "About us" or "Privacy".
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $body
 * @property Carbon|null $updated_at
 */
#[Fillable(['title', 'slug', 'body'])]
class Page extends Model
{
    /**
     * Pages with something to read; empty ones stay off the public site.
     *
     * @param  Builder<Page>  $query
     */
    public function scopeFilled(Builder $query): void
    {
        $query->whereNotNull('body')->where('body', '!=', '');
    }
}
