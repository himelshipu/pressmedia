<x-admin.form-page :title="$account->exists ? __('users.edit') : __('users.new')"
    :action="$account->exists ? route('admin.users.update', $account) : route('admin.users.store')"
    :method="$account->exists ? 'PUT' : 'POST'" :back="route('admin.users.index')" :back-label="__('users.title')" autocomplete="off">
    <x-slot:notice>
        @if (! $errors->has('limit') && $full)
            <x-admin.alert type="warning" class="mb-4">{{ __('users.limit_reached') }}</x-admin.alert>
        @endif
    </x-slot:notice>

    <x-admin.card :title="__('common.details')">
        <div class="grid gap-4 md:grid-cols-2">
            <x-admin.input name="name" :label="__('users.name')" :value="$account->name" required maxlength="100" />
            <x-admin.input type="email" name="email" :label="__('admin.auth.email')" :value="$account->email" required maxlength="255" />
            <x-admin.input type="password" name="password" :label="$account->exists ? __('admin.auth.new_password') : __('admin.auth.password')"
                :hint="$account->exists ? __('users.password_keep') : __('admin.auth.password_hint')" :required="! $account->exists" autocomplete="new-password" />
            <x-admin.input type="password" name="password_confirmation" :label="__('users.password_repeat')" :required="! $account->exists" autocomplete="new-password" />
        </div>
    </x-admin.card>

    <x-slot:side>
        <x-admin.card :title="__('common.settings')">
            <div class="space-y-5">
                @if ($isSelf)
                    <p class="text-neutral-500">{{ __('users.self_note') }}</p>
                @else
                    <x-admin.select name="role" :label="__('users.role')" :options="$roles" :value="$account->role" />
                    <x-admin.checkbox name="is_active" :label="__('users.can_sign_in')" :checked="$account->is_active" />
                @endif
            </div>
        </x-admin.card>
    </x-slot:side>
</x-admin.form-page>
