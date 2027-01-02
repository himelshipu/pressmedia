<?php

declare(strict_types=1);

namespace App\Support\Views;

/**
 * Counts one reading of a story. "flush" writes anything held back.
 */
interface ViewCounter
{
    public function record(int $newsId): void;

    /**
     * @return int How many stories were written to the database.
     */
    public function flush(): int;
}
