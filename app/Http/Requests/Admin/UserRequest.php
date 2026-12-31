<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use App\Models\User;
use App\Support\UserLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = $this->target();
        return $target ? $this->actor()->can('update', $target) : $this->actor()->can('create', User::class);
    }

    private function actor(): User
    {
        $user = $this->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    public function target(): ?User
    {
        $user = $this->route('user');

        return $user instanceof User ? $user : null;
    }

    /**
     * Nobody changes their own role or switches themselves off.
     */
    public function isSelf(): bool
    {
        return $this->target()?->is($this->user()) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $target = $this->target();

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($target?->id)],
            'password' => [$target ? 'nullable' : 'required', 'confirmed', Password::defaults()],
            ...($this->isSelf() ? [] : [
                'role' => ['required', Rule::in(array_column($this->actor()->role->assignableRoles(), 'value'))],
                'is_active' => ['boolean'],
            ]),
        ];
    }

    /**
     * The message never says that another account exists: some accounts must
     * stay unknown to the person filling in the form.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['email.unique' => __('users.email_unavailable')];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isEmpty() && $this->takesSeat() && app(UserLimit::class)->isReached()) {
                $validator->errors()->add('limit', __('users.limit_reached'));
            }
        }];
    }

    /**
     * Whether saving adds one to the number of accounts the package counts.
     */
    private function takesSeat(): bool
    {
        if ($this->isSelf()) {
            return false;
        }

        $target = $this->target();
        $counted = $target !== null && $target->is_active && ! $target->isSuperadmin();
        $counts = $this->boolean('is_active') && $this->input('role') !== Role::Superadmin->value;

        return $counts && ! $counted;
    }
}
