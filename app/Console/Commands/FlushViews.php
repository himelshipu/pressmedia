<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\Views\ViewCounter;
use Illuminate\Console\Command;

class FlushViews extends Command
{
    protected $signature = 'views:flush';

    protected $description = 'Write buffered view counts to the database';

    public function handle(ViewCounter $counter): int
    {
        $this->components->info($counter->flush().' stories updated.');

        return self::SUCCESS;
    }
}
