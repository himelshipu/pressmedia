<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;

/**
 * Optional features, switched per site. The list and the defaults live in
 * config('pressmedia.features'); the site's choices in the "features" setting.
 */
class Features
{
    public function __construct(private readonly Settings $settings)
    {
    }

    public function enabled(string $feature): bool
    {
        return $this->all()[$feature] ?? false;
    }

    /**
     * @return array<string, bool>
     */
    public function all(): array
    {
        /** @var array<string, bool> $defaults */
        $defaults = config('pressmedia.features', []);
        $chosen = $this->settings->get('features');

        foreach (is_array($chosen) ? $chosen : [] as $feature => $on) {
            if (array_key_exists($feature, $defaults)) {
                $defaults[$feature] = (bool) $on;
            }
        }

        return $defaults;
    }

    public function set(string $feature, bool $on): void
    {
        if (! array_key_exists($feature, $this->all())) {
            throw new InvalidArgumentException("Unknown feature [{$feature}].");
        }

        $chosen = $this->settings->get('features');

        $this->settings->set('features', [...(is_array($chosen) ? $chosen : []), $feature => $on]);
    }
}
