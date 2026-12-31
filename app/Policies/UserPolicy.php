<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;

/**
 * Admins manage every visible account; an Online Head manages Sub-editors.
 * Superadmin passes through Gate::before().
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role->assignableRoles() !== [];
    }

    /**
     * Without a role: may the user create accounts at all?
     */
    public function create(User $user, ?Role $role = null): bool
    {
        $assignable = $user->role->assignableRoles();

        return $role === null ? $assignable !== [] : in_array($role, $assignable, true);
    }

    public function update(User $user, User $target): bool
    {
        return in_array($target->role, $user->role->assignableRoles(), true);
    }

    /**
     * Activating or deactivating. Nobody may lock themselves out.
     */
    public function toggle(User $user, User $target): bool
    {
        return ! $user->is($target) && $this->update($user, $target);
    }

    public function delete(User $user, User $target): bool
    {
        return $this->toggle($user, $target);
    }
}
