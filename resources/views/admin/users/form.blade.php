<x-admin.layout :title="$account->exists ? __('users.edit') : __('users.new')">
    @error('limit')
        <x-admin.alert type="error" class="mb-4 max-w-2xl">{{ $message }}</x-admin.alert>
    @else
        @if ($full)
            <x-admin.alert type="warning" class="mb-4 max-w-2xl">{{ __('users.limit_reached') }}</x-admin.alert>
        @endif
    @enderror

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ $account->exists ? route('admin.users.update', $account) : route('admin.users.store') }}" class="space-y-4" autocomplete="off">
            @csrf
            @if ($account->exists) @method('PUT') @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="name" :label="__('users.name')" :value="$account->name" required maxlength="100" />
                <x-admin.input type="email" name="email" :label="__('admin.auth.email')" :value="$account->email" required maxlength="255" />
                <x-admin.input type="password" name="password" :label="$account->exists ? __('admin.auth.new_password') : __('admin.auth.password')"
                    :hint="$account->exists ? __('users.password_keep') : __('admin.auth.password_hint')" :required="! $account->exists" autocomplete="new-password" />
                <x-admin.input type="password" name="password_confirmation" :label="__('users.password_repeat')" :required="! $account->exists" autocomplete="new-password" />
            </div>

            @if ($isSelf)
                <p class="text-sm text-neutral-500">{{ __('users.self_note') }}</p>
            @else
                <x-admin.select name="role" :label="__('users.role')" :options="$roles" :value="$account->role" />
                <x-admin.checkbox name="is_active" :label="__('users.can_sign_in')" :checked="$account->is_active" />
            @endif

            <div class="flex flex-wrap gap-2 pt-2">
                <x-admin.button>{{ __('common.save') }}</x-admin.button>
                <x-admin.button variant="secondary" :href="route('admin.users.index')">{{ __('common.cancel') }}</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin.layout>
