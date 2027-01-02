<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Support\Seo\Sitemaps;
use Illuminate\Http\Response;

class SitemapController extends FrontController
{
    public function index(Sitemaps $sitemaps): Response
    {
        return $this->xml($sitemaps->index());
    }

    public function pages(Sitemaps $sitemaps): Response
    {
        return $this->xml($sitemaps->pages());
    }

    public function month(Sitemaps $sitemaps, string $month): Response
    {
        $content = $sitemaps->month($month);
        abort_if($content === null, 404);

        return $this->xml($content);
    }

    public function news(Sitemaps $sitemaps): Response
    {
        return $this->xml($sitemaps->news());
    }

    private function xml(string $content): Response
    {
        return response($content, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
