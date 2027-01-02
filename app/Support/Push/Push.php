<?php

declare(strict_types=1);

namespace App\Support\Push;

/**
 * Whether this site can send Web Push: the feature is on and it has its keys.
 */
class Push
{
    public static function ready(): bool
    {
        return feature('webpush')
            && (bool) config('webpush.vapid.public_key')
            && (bool) config('webpush.vapid.private_key');
    }

    /**
     * We post to whatever address a browser hands us, so only the browsers'
     * own push services are accepted.
     */
    public static function allowsEndpoint(string $endpoint): bool
    {
        $parts = parse_url($endpoint);

        if (($parts['scheme'] ?? null) !== 'https' || isset($parts['port']) || isset($parts['user'])) {
            return false;
        }

        $host = strtolower($parts['host'] ?? '');

        foreach ((array) config('pressmedia.push.hosts') as $allowed) {
            if ($host === $allowed || str_ends_with($host, '.'.$allowed)) {
                return true;
            }
        }

        return false;
    }
}
