<?php

declare(strict_types=1);

namespace App\View\Components\Home;

use App\Models\Gallery;
use App\Models\HomeSection;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\Component;

/**
 * The newest videos or albums, for the homepage.
 */
class Galleries extends Component
{
    public function __construct(public readonly HomeSection $section)
    {
    }

    public function render(): View
    {
        $type = $this->section->type->gallery();

        return view('components.home.galleries', [
            'type' => $type,
            'galleries' => $type === null
                ? new Collection()
                : Gallery::query()->forList($type)->limit($this->section->items)->get(),
        ]);
    }
}
