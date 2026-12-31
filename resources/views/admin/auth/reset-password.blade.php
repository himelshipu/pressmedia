<x-admin.auth-card :title="__('admin.auth.reset_title')">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-admin.input name="email" type="email" :label="__('admin.auth.email')" :value="$email" autocomplete="username" required />
        <x-admin.input name="password" type="password" :label="__('admin.auth.new_password')" :hint="__('admin.auth.password_hint')" autocomplete="new-password" required />
        <x-admin.input name="password_confirmation" type="password" :label="__('admin.auth.password_confirmation')" autocomplete="new-password" required />
        <x-admin.button class="w-full">{{ __('admin.auth.reset') }}</x-admin.button>
    </form>
</x-admin.auth-card>
