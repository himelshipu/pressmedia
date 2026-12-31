<x-admin.auth-card :title="__('admin.auth.login_title')" :intro="__('admin.auth.login_intro')">
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf
        <x-admin.input name="email" type="email" :label="__('admin.auth.email')" autocomplete="username" required autofocus />
        <x-admin.input name="password" type="password" :label="__('admin.auth.password')" autocomplete="current-password" required />
        <x-admin.checkbox name="remember" :label="__('admin.auth.remember')" />
        <x-admin.button class="w-full">{{ __('admin.auth.sign_in') }}</x-admin.button>
    </form>
    <p class="mt-5 text-center text-sm">
        <a href="{{ route('password.request') }}" class="font-medium text-brand hover:underline">{{ __('admin.auth.forgot') }}</a>
    </p>
</x-admin.auth-card>
