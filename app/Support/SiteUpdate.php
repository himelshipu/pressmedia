<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Throwable;

/**
 * What a deploy needs, for hosting without a terminal.
 */
class SiteUpdate
{
    /**
     * @return list<array{command: string, ok: bool, output: string}>
     */
    public function run(): array
    {
        $steps = [['migrate', ['--force' => true]], ['optimize:clear', []]];

        // Caching the config on a developer's machine would point the tests at the real database.
        if (app()->isProduction()) {
            $steps[] = ['optimize', []];
        }

        if (! file_exists(public_path('storage'))) {
            $steps[] = ['storage:link', []];
        }

        $results = [];

        foreach ($steps as [$command, $options]) {
            try {
                $code = Artisan::call($command, $options);
                $results[] = ['command' => $command, 'ok' => $code === 0, 'output' => trim(Artisan::output())];
            } catch (Throwable $error) {
                report($error);
                $results[] = ['command' => $command, 'ok' => false, 'output' => $error->getMessage()];
            }

            // A half-migrated site must not be cached.
            if (! $results[array_key_last($results)]['ok']) {
                break;
            }
        }

        return $results;
    }
}
