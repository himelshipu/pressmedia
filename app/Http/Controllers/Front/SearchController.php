<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends FrontController
{
    /** Shorter than this matches nearly everything. */
    private const MIN_LENGTH = 2;

    public function __invoke(Request $request): View
    {
        $input = $request->query('q');
        $term = is_string($input) ? mb_substr(trim($input), 0, 100) : '';

        $news = mb_strlen($term) < self::MIN_LENGTH
            ? null
            : News::search($term)
                ->query(fn ($query) => $query->forList())
                ->simplePaginate(15)
                // Scout adds "query" to the address; ours is "q".
                ->appends(['q' => $term, 'query' => null]);

        return view('front.search', ['term' => $term, 'news' => $news]);
    }
}
