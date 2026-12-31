<?php

declare(strict_types=1);

namespace App\Support;

use Closure;
use DateTimeInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Cache for anything built from site content. Every key carries a version, so
 * flush() retires them all at once on any cache driver, without tags.
 *
 * Store arrays and scalars only: cached objects are not unserialised.
 */
class ContentCache
{
    private const VERSION_KEY = 'content.version';

    /**
     * @template T
     *
     * @param  Closure(): T  $build
     * @return T
     */
    public function remember(string $key, DateTimeInterface|int $ttl, Closure $build): mixed
    {
        return Cache::remember("content.{$this->version()}.{$key}", $ttl, $build);
    }

    public function flush(): void
    {
        Cache::forever(self::VERSION_KEY, (string) Str::ulid());
    }

    private function version(): string
    {
        return (string) Cache::get(self::VERSION_KEY, '0');
    }
}
