<x-layouts.admin :title="__('system.title')">
    <header class="border-b border-neutral-800 bg-neutral-900 text-white">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-3 px-4 sm:px-6">
            <p class="flex items-center gap-2.5 font-semibold">
                <x-admin.icon name="shield" />
                {{ __('system.title') }}
            </p>
            <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-neutral-300 hover:bg-neutral-800 hover:text-white">
                {{ __('system.to_admin') }}
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:py-8">
        <x-admin.flash />

        <x-admin.card :title="__('system.information')">
            <dl class="grid grid-cols-2 gap-4 text-sm sm:grid-cols-4">
                @foreach ($information as $key => $value)
                    <div>
                        <dt class="text-neutral-500">{{ __('system.info.'.$key) }}</dt>
                        <dd class="mt-0.5 font-semibold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-admin.card>

        <section class="space-y-3">
            <h2 class="font-semibold">{{ __('system.users') }}</h2>

            <x-admin.table>
                <x-slot:head>
                    <tr>
                        <th>{{ __('system.user') }}</th>
                        <th>{{ __('system.role') }}</th>
                        <th>{{ __('system.status') }}</th>
                        <th>{{ __('system.last_login') }}</th>
                        <th><span class="sr-only">{{ __('system.actions') }}</span></th>
                    </tr>
                </x-slot:head>
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <p class="font-medium">{{ $user->name }}</p>
                            <p class="text-neutral-500">{{ $user->email }}</p>
                        </td>
                        <td class="whitespace-nowrap">{{ $user->role->label() }}</td>
                        <td>
                            <x-admin.badge :color="$user->is_active ? 'green' : 'gray'">
                                {{ $user->is_active ? __('system.active') : __('system.inactive') }}
                            </x-admin.badge>
                        </td>
                        <td class="whitespace-nowrap text-neutral-600">{{ $user->last_login_at?->diffForHumans() ?? __('system.never') }}</td>
                        <td class="text-right">
                            @if ($user->is_active && ! $user->isSuperadmin())
                                <form method="POST" action="{{ route('system.login-as', $user) }}">
                                    @csrf
                                    <x-admin.button variant="secondary" class="py-1.5! whitespace-nowrap">{{ __('system.login_as') }}</x-admin.button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-admin.table>

            {{ $users->links() }}
        </section>
    </main>
</x-layouts.admin>
