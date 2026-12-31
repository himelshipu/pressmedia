<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\View\View;

/**
 * The latest news for now; the homepage sections arrive with phase 4.
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        $news = News::query()->forList()->limit(13)->get();

        return $news->isEmpty()
            ? view('front.coming-soon')
            : view('front.home', ['news' => $news]);
    }
}
