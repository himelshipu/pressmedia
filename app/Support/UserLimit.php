<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\Role;
use App\Models\User;

/**
 * The package's cap on active staff accounts. Accounts of the service provider
 * never count, whoever is asking.
 */
class UserLimit
{
    public function max(): ?int
    {
        $limit = setting('user_limit');

        return $limit === null || $limit === '' ? null : (int) $limit;
    }

    public function used(): int
    {
        return User::query()->where('is_active', true)->where('role', '!=', Role::Superadmin->value)->count();
    }

    public function isReached(): bool
    {
        $max = $this->max();

        return $max !== null && $this->used() >= $max;
    }
}
