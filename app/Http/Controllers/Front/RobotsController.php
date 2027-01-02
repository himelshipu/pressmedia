<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use Illuminate\Http\Response;

/**
 * A route, not a file, so the sitemap addresses carry this site's domain.
 */
class RobotsController extends FrontController
{
    public function __invoke(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /install',
            'Disallow: /search',
            '',
            'Sitemap: '.url('sitemap.xml'),
            'Sitemap: '.url('news-sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
