<x-layouts.admin :title="__('install.title')">
    <main class="mx-auto max-w-2xl px-4 py-8 sm:px-6 sm:py-12">
        <h1 class="text-2xl font-semibold tracking-tight">{{ __('install.title') }}</h1>
        <p class="mt-1 text-sm text-neutral-600">{{ __('install.intro') }}</p>

        @if ($databaseError)
            <x-admin.alert type="error" class="mt-6">{{ __('install.database_error') }}</x-admin.alert>
        @endif

        <form method="POST" action="{{ route('install.store') }}" class="mt-6 space-y-5"
            x-data="{ busy: false }" x-on:submit="busy = true">
            @csrf

            <x-admin.card :title="__('install.site')">
                <x-admin.input name="site_name" :label="__('install.site_name')" required />
            </x-admin.card>

            @foreach (['admin', 'superadmin'] as $account)
                <x-admin.card :title="__('install.'.$account.'.title')">
                    <p class="mb-4 text-sm text-neutral-600">{{ __('install.'.$account.'.help') }}</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.input :name="$account.'_name'" :label="__('install.name')" required />
                        <x-admin.input :name="$account.'_email'" type="email" :label="__('install.email')" autocomplete="off" required />
                        <x-admin.input :name="$account.'_password'" type="password" :label="__('install.password')"
                            :hint="__('admin.auth.password_hint')" autocomplete="new-password" required />
                        <x-admin.input :name="$account.'_password_confirmation'" type="password"
                            :label="__('install.password_confirmation')" autocomplete="new-password" required />
                    </div>
                </x-admin.card>
            @endforeach

            <x-admin.button class="w-full sm:w-auto" x-bind:disabled="busy" :disabled="$databaseError">
                <span x-show="! busy">{{ __('install.submit') }}</span>
                <span x-cloak x-show="busy">{{ __('install.working') }}</span>
            </x-admin.button>
        </form>
    </main>
</x-layouts.admin>
