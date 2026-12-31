<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends FrontController
{
    public function __invoke(string $slug): View
    {
        return view('front.page', ['page' => Page::query()->filled()->where('slug', $slug)->firstOrFail()]);
    }
}
