<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Database\Eloquent\Collection;

abstract class FrontController extends Controller
{
    /**
     * Headlines for the sidebar.
     *
     * @param  array<int|string>  $except
     * @return Collection<int, News>
     */
    protected function latest(int $limit = 6, array $except = []): Collection
    {
        return News::query()->forList()->whereKeyNot($except)->limit($limit)->get();
    }
}
