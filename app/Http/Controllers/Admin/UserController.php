<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use App\Support\UserLimit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Accounts are deactivated, never deleted: news keeps pointing at its author.
 */
class UserController extends Controller
{
    public function index(Request $request, UserLimit $limit): View
    {
        return view('admin.users.index', [
            // Only the accounts this person is allowed to manage.
            'users' => User::query()
                ->select(['id', 'name', 'email', 'role', 'is_active', 'last_login_at'])
                ->whereIn('role', array_column($this->actor($request)->role->assignableRoles(), 'value'))
                ->orderByDesc('is_active')
                ->orderBy('name')
                ->simplePaginate(30),
            'limit' => $limit,
        ]);
    }

    public function create(Request $request, UserLimit $limit): View
    {
        return $this->form($request, new User(), $limit);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->save(new User(), $request);

        return redirect()->route('admin.users.index')->with('status', __('users.created'));
    }

    public function edit(Request $request, User $user, UserLimit $limit): View
    {
        return $this->form($request, $user, $limit);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        // Changing the signed-in instance keeps the current session alive
        // after a password change.
        $this->save($request->isSelf() ? $this->actor($request) : $user, $request);

        return redirect()->route('admin.users.index')->with('status', __('users.saved'));
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    private function save(User $account, UserRequest $request): void
    {
        $data = $request->validated();

        $account->fill(['name' => $data['name'], 'email' => Str::lower($data['email'])]);

        if (! empty($data['password'])) {
            $account->password = $data['password'];
        }

        if (! $request->isSelf()) {
            $account->role = Role::from($data['role']);
            $account->is_active = $data['is_active'];
        }

        // Old "remember me" cookies must not outlive a new password or a
        // switched-off account.
        if ($account->exists && $account->isDirty(['password', 'is_active'])) {
            $account->setRememberToken(Str::random(60));
        }

        $account->save();
    }

    private function form(Request $request, User $account, UserLimit $limit): View
    {
        $roles = [];

        foreach ($this->actor($request)->role->assignableRoles() as $role) {
            $roles[$role->value] = $role->label();
        }

        return view('admin.users.form', [
            'account' => $account,
            'roles' => $roles,
            'isSelf' => $account->is($request->user()),
            'full' => ! $account->exists && $limit->isReached(),
        ]);
    }
}
