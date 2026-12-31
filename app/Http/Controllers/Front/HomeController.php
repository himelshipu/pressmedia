<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Support\Home\HomePage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(HomePage $home): View
    {
        $rows = $home->rows();
        $layout = (string) setting('home_layout');

        return $rows === []
            ? view('front.coming-soon')
            : view('front.home.index', [
                'rows' => $rows,
                'layout' => in_array($layout, ['classic', 'magazine', 'modern'], true) ? $layout : 'classic',
            ]);
    }
}
