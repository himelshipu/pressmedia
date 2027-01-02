<?php

declare(strict_types=1);

use App\Models\DailyView;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Without a long-running worker (shared hosting), cron drains the queue.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
    ->everyMinute()
    ->withoutOverlapping(10)
    ->when(fn () => config('queue.default') === 'database');

Schedule::command('news:publish-due')->everyMinute()->withoutOverlapping(10);

Schedule::command('views:flush')
    ->everyFiveMinutes()
    ->withoutOverlapping(10)
    ->when(fn () => config('pressmedia.views.buffer') === 'redis');

Schedule::command('model:prune', ['--model' => [DailyView::class]])->daily();
