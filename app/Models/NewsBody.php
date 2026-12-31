<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $news_id
 * @property string|null $body
 */
#[Fillable(['body'])]
class NewsBody extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'news_id';
}
