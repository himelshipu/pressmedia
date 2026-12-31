<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\NewsStatus;
use App\Models\News;
use Illuminate\Console\Command;

class PublishDueNews extends Command
{
    protected $signature = 'news:publish-due';

    protected $description = 'Announce scheduled news whose time has arrived';

    public function handle(): int
    {
        // Readers already see it (the query checks the time); this runs the follow-up work.
        News::query()
            ->where('status', NewsStatus::Published)
            ->where('published_at', '<=', now())
            ->whereNull('announced_at')
            ->chunkById(100, fn ($items) => $items->each->announce());

        return self::SUCCESS;
    }
}
