<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Permission;
use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::ViewNews->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::WriteNews->value);
    }

    public function update(User $user, News $news): bool
    {
        return $user->can(Permission::WriteNews->value);
    }

    public function publish(User $user): bool
    {
        return $user->can(Permission::PublishNews->value);
    }

    public function delete(User $user, News $news): bool
    {
        return $user->can(Permission::DeleteNews->value);
    }
}
