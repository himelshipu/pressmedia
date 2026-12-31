<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Where a site runs. It only decides the default drivers; application code
 * must never branch on it.
 */
enum HostingMode: string
{
    case Shared = 'shared';
    case Vps = 'vps';

    /**
     * Default drivers for this mode, with any non-empty override applied.
     *
     * Overrides come straight from env(), which may also yield booleans; only
     * non-empty strings name a driver.
     *
     * @param  array<string, bool|string|null>  $overrides
     * @return array<string, string>
     */
    public function drivers(array $overrides = []): array
    {
        $defaults = match ($this) {
            self::Shared => [
                'cache' => 'file',
                'session' => 'file',
                'queue' => 'database',
                'search' => 'database',
            ],
            self::Vps => [
                'cache' => 'redis',
                'session' => 'redis',
                'queue' => 'redis',
                'search' => 'meilisearch',
            ],
        };

        return array_merge($defaults, array_filter(
            $overrides,
            static fn (bool|string|null $driver): bool => is_string($driver) && $driver !== '',
        ));
    }
}
