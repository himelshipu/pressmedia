<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

/**
 * Removes pages from Cloudflare's cache; every page when no address is given.
 */
class PurgeCloudflare implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    /**
     * @param  list<string>  $urls
     */
    public function __construct(public readonly array $urls)
    {
    }

    public static function isConfigured(): bool
    {
        return filled(config('pressmedia.cloudflare.token')) && filled(config('pressmedia.cloudflare.zone'));
    }

    public function handle(): void
    {
        if (! self::isConfigured()) {
            return;
        }

        Http::withToken((string) config('pressmedia.cloudflare.token'))
            ->timeout(15)
            ->post(
                'https://api.cloudflare.com/client/v4/zones/'.config('pressmedia.cloudflare.zone').'/purge_cache',
                $this->urls === [] ? ['purge_everything' => true] : ['files' => $this->urls],
            )
            ->throw();
    }
}
