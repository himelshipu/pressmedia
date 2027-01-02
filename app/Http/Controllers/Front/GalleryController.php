<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Enums\GalleryType;
use App\Models\Gallery;
use App\Models\Media;
use Illuminate\View\View;

class GalleryController extends FrontController
{
    public function index(string $type): View
    {
        $type = GalleryType::from($type);

        return view('front.galleries.index', [
            'type' => $type,
            'galleries' => Gallery::query()->forList($type)->simplePaginate(12),
        ]);
    }

    public function show(string $slug, string $type): View
    {
        $type = GalleryType::from($type);
        $gallery = Gallery::query()->published()->where('type', $type->value)->where('slug', $slug)->with('cover')->firstOrFail();

        return view('front.galleries.show', [
            'type' => $type,
            'gallery' => $gallery,
            'media' => Media::query()->whereKey(array_column($gallery->items, 'media'))->get()->keyBy('id'),
            'others' => Gallery::query()->forList($type)->whereKeyNot($gallery->id)->limit(4)->get(),
        ]);
    }
}
