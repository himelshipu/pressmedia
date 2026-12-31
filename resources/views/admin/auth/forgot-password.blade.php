<x-admin.auth-card :title="__('admin.auth.forgot_title')" :intro="__('admin.auth.forgot_intro')">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-admin.input name="email" type="email" :label="__('admin.auth.email')" autocomplete="username" required autofocus />
        <x-admin.button class="w-full">{{ __('admin.auth.send_link') }}</x-admin.button>
    </form>
    <p class="mt-5 text-center text-sm">
        <a href="{{ route('login') }}" class="font-medium text-brand hover:underline">{{ __('admin.auth.back_to_login') }}</a>
    </p>
</x-admin.auth-card>
