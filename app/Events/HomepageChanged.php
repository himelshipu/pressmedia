<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Sections, pins or anything else the public menus and homepage are built from.
 */
class HomepageChanged
{
    use Dispatchable;
}
