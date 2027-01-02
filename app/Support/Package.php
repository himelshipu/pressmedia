<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * How long the site's package runs. After the last day there is a notice; after
 * the days of grace, nothing new can be published.
 */
class Package
{
    public const GRACE_DAYS = 14;

    public function expiresAt(): ?CarbonImmutable
    {
        $date = setting('package_expires_at');

        return is_string($date) && $date !== '' ? CarbonImmutable::parse($date)->endOfDay() : null;
    }

    public function isExpired(): bool
    {
        return $this->expiresAt()?->isPast() ?? false;
    }

    public function blocksPublishing(): bool
    {
        return $this->expiresAt()?->addDays(self::GRACE_DAYS)->isPast() ?? false;
    }
}
