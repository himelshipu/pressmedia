<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * Keeps Superadmin accounts out of every query unless a Superadmin is asking.
 *
 * Hidden by default: guests, queued jobs and console commands do not see them
 * either. Authentication bypasses this through StaffUserProvider.
 *
 * @implements Scope<Model>
 */
class HideSuperadminScope implements Scope
{
    /**
     * @param  Builder<covariant Model>  $builder
     */
    public function apply(Builder $builder, Model $model): void
    {
        // hasUser() never triggers a lookup, which would re-enter this scope.
        $viewer = Auth::hasUser() ? Auth::user() : null;

        if ($viewer instanceof User && $viewer->isSuperadmin()) {
            return;
        }

        $builder->where($model->qualifyColumn('role'), '!=', Role::Superadmin->value);
    }
}
