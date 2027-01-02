<x-layouts.admin :title="__('system.title')">
    <header class="bg-neutral-950 text-white">
        <div class="mx-auto flex h-14 max-w-4xl items-center justify-between gap-3 px-4">
            <p class="flex items-center gap-2.5 font-semibold">
                <x-admin.icon name="shield" />
                {{ __('system.title') }}
            </p>
            <a href="{{ route('admin.dashboard') }}" class="py-2 text-sm font-medium text-neutral-300 hover:text-white">{{ __('system.to_admin') }}</a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl space-y-10 px-4 py-6 lg:py-8">
        <div>
            <x-admin.flash />

            @if (session('update'))
                <x-admin.card :title="__('system.update_result')" flush>
                    @foreach (session('update') as $step)
                        <div class="border-b border-neutral-100 py-2 last:border-0">
                            <p class="flex items-center justify-between gap-3 text-sm font-semibold">
                                <code>{{ $step['command'] }}</code>
                                <x-admin.badge :color="$step['ok'] ? 'green' : 'red'">{{ $step['ok'] ? __('system.done') : __('system.failed') }}</x-admin.badge>
                            </p>
                            <pre class="mt-1 overflow-x-auto text-xs text-neutral-500">{{ $step['output'] }}</pre>
                        </div>
                    @endforeach
                </x-admin.card>
            @endif
        </div>

        <x-admin.card :title="__('system.site')">
            <form method="POST" action="{{ route('system.settings') }}" class="space-y-6">
                @csrf @method('PUT')

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.select name="home_layout" :label="__('system.home_layout')" :options="__('system.layouts')" :value="$values['home_layout']" />
                    <x-admin.select name="header_style" :label="__('system.header_style')" :options="__('system.headers')" :value="$values['header_style']" />
                    <x-admin.input type="color" name="theme_color" :label="__('system.theme_color')" :value="$values['theme_color']" class="h-10" />
                    <x-admin.input type="date" name="package_expires_at" :label="__('system.package_expires_at')" :value="$values['package_expires_at']"
                        :hint="__('system.package_hint', ['days' => \App\Support\Package::GRACE_DAYS])" />
                    <x-admin.input type="number" name="user_limit" :label="__('system.user_limit')" :value="$values['user_limit']" min="1" :hint="__('system.user_limit_hint')" />
                </div>

                <fieldset>
                    <legend class="text-sm font-semibold">{{ __('system.features') }}</legend>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach ($features as $name => $on)
                            <x-admin.checkbox :name="'features['.$name.']'" :label="__('system.feature.'.$name)" :checked="$on" />
                        @endforeach
                    </div>
                </fieldset>

                <x-admin.button>{{ __('common.save') }}</x-admin.button>
            </form>
        </x-admin.card>

        <x-admin.card :title="__('system.maintenance')">
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('system.update') }}" x-data x-on:submit="if (! confirm(@js(__('system.update_confirm')))) $event.preventDefault()">
                    @csrf
                    <x-admin.button variant="secondary">{{ __('system.run_update') }}</x-admin.button>
                </form>
                <form method="POST" action="{{ route('system.clear-cache') }}">
                    @csrf
                    <x-admin.button variant="secondary">{{ __('system.clear_cache') }}</x-admin.button>
                </form>
            </div>
        </x-admin.card>

        <x-admin.card :title="__('system.information')">
            <dl class="grid grid-cols-2 gap-4 text-sm sm:grid-cols-4">
                @foreach ($information as $key => $value)
                    <div>
                        <dt class="text-neutral-500">{{ __('system.info.'.$key) }}</dt>
                        <dd class="mt-0.5 font-semibold break-words">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-admin.card>

        <section class="space-y-3">
            <h2 class="text-sm font-semibold">{{ __('system.users') }}</h2>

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
                            <x-admin.badge :color="$user->is_active ? 'green' : 'gray'">{{ $user->is_active ? __('system.active') : __('system.inactive') }}</x-admin.badge>
                        </td>
                        <td class="whitespace-nowrap text-neutral-600">{{ $user->last_login_at?->diffForHumans() ?? __('system.never') }}</td>
                        <td class="text-right">
                            @if ($user->is_active && ! $user->isSuperadmin())
                                <form method="POST" action="{{ route('system.login-as', $user) }}">
                                    @csrf
                                    <x-admin.button variant="secondary" class="whitespace-nowrap">{{ __('system.login_as') }}</x-admin.button>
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
