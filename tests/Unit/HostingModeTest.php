<?php

declare(strict_types=1);

use App\Enums\HostingMode;

it('needs no extra services on shared hosting', function () {
    expect(HostingMode::Shared->drivers())->toBe([
        'cache' => 'file',
        'session' => 'file',
        'queue' => 'database',
        'search' => 'database',
    ]);
});

it('uses redis and meilisearch on a vps', function () {
    expect(HostingMode::Vps->drivers())->toBe([
        'cache' => 'redis',
        'session' => 'redis',
        'queue' => 'redis',
        'search' => 'meilisearch',
    ]);
});

it('lets a single driver be overridden and ignores empty values', function () {
    $drivers = HostingMode::Vps->drivers(['cache' => 'database', 'queue' => '', 'search' => null]);

    expect($drivers)->toMatchArray(['cache' => 'database', 'queue' => 'redis', 'search' => 'meilisearch']);
});
