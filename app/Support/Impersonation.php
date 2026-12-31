<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Lets a Superadmin use the panel as another account and come back.
 */
class Impersonation
{
    private const SESSION_KEY = 'impersonator_id';

    public function active(): bool
    {
        return session()->has(self::SESSION_KEY);
    }

    public function start(User $impersonator, User $target): void
    {
        $this->switchTo($target);

        session()->put(self::SESSION_KEY, $impersonator->getKey());
    }

    /**
     * Return to the original account. Signs out completely if that account is
     * no longer an active Superadmin.
     */
    public function stop(): bool
    {
        $id = session()->pull(self::SESSION_KEY);
        $impersonator = Auth::createUserProvider('users')?->retrieveById($id);

        if (! $impersonator instanceof User || ! $impersonator->isSuperadmin() || ! $impersonator->is_active) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();

            return false;
        }

        $this->switchTo($impersonator);

        return true;
    }

    private function switchTo(User $user): void
    {
        Auth::login($user);

        // Belongs to the previous account; AuthenticateSession stores the new one.
        session()->forget('password_hash_'.Auth::getDefaultDriver());
    }
}
