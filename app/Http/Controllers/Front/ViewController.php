<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Support\Views\ViewCounter;
use Illuminate\Http\Response;

/**
 * The beacon a news page sends, so pages served from Cloudflare are counted.
 */
class ViewController extends FrontController
{
    public function __invoke(ViewCounter $counter, int $news): Response
    {
        $counter->record($news);

        return response()->noContent();
    }
}
