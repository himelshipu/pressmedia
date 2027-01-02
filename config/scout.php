<?php

declare(strict_types=1);

use App\Models\News;

// Only what differs from Scout's defaults. The driver comes from config/pressmedia.php.
return [
    'driver' => env('SCOUT_DRIVER') ?: 'database',

    'after_commit' => true,

    'meilisearch' => [
        'host' => env('MEILISEARCH_HOST') ?: 'http://127.0.0.1:7700',
        'key' => env('MEILISEARCH_KEY'),
        // Applied by `php artisan scout:sync-index-settings`.
        'index-settings' => [
            News::class => [
                'searchableAttributes' => ['title', 'shoulder', 'sub_title', 'excerpt'],
            ],
        ],
    ],
];
