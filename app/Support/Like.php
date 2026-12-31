<?php

declare(strict_types=1);

namespace App\Support;

class Like
{
    /**
     * A "contains" pattern in which the user's own % and _ are literal.
     */
    public static function contains(string $term): string
    {
        return '%'.addcslashes($term, '%_\\').'%';
    }
}
