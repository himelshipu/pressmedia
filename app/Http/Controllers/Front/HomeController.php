<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Reporter;
use App\Support\Home\HomePage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request, HomePage $home): View
    {
        $rows = $home->rows();
        // On a developer's machine ?layout= previews another layout without changing the setting.
        $layout = app()->environment('local', 'testing') && is_string($request->query('layout'))
            ? $request->query('layout')
            : (string) setting('home_layout');

        return $rows === []
            ? view('front.coming-soon')
            : view('front.home.index', [
                'rows' => $rows,
                'layout' => in_array($layout, ['classic', 'magazine', 'modern'], true) ? $layout : 'classic',
                // Shown beside the narrow category columns.
                'reporters' => feature('reporters_page')
                    ? Reporter::query()->withReportCount()->limit(2)->get()
                    : new Collection(),
            ]);
    }
}
