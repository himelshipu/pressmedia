@props(['title', 'subtitle' => null])
@php
    $user = auth()->user();
    $menu = app(\App\Support\AdminMenu::class)->for($user);
@endphp
<x-layouts.admin :title="$title">
    <div x-data="{ open: false }"
        x-effect="document.documentElement.classList.toggle('max-lg:overflow-hidden', open)"
        x-on:keydown.escape.window="open = false">

        <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow">
            {{ __('admin.layout.skip') }}
        </a>

        <div x-cloak x-show="open" x-transition.opacity x-on:click="open = false" class="fixed inset-0 z-30 bg-neutral-900/50 lg:hidden"></div>

        <aside id="sidebar" x-bind:class="open && 'max-lg:visible! max-lg:translate-x-0!'"
            class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-neutral-200 bg-white transition-[translate,visibility] duration-200 max-lg:invisible max-lg:-translate-x-full">
            <div class="flex h-16 items-center justify-between gap-2 border-b border-neutral-200 px-5">
                <a href="{{ route('admin.dashboard') }}" class="truncate font-serif text-lg font-bold">{{ site_name() }}</a>
                <button type="button" x-on:click="open = false" class="-mr-2 rounded-lg p-2 text-neutral-500 hover:bg-neutral-100 lg:hidden">
                    <x-admin.icon name="close" />
                    <span class="sr-only">{{ __('admin.layout.close_menu') }}</span>
                </button>
            </div>

            <nav aria-label="{{ __('admin.layout.main_menu') }}" class="flex-1 space-y-0.5 overflow-y-auto p-3">
                @foreach ($menu as $item)
                    @php $active = request()->routeIs($item['route'], \Illuminate\Support\Str::beforeLast($item['route'], '.index').'.*'); @endphp
                    <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium',
                            'bg-neutral-900 text-white' => $active,
                            'text-neutral-700 hover:bg-neutral-100' => ! $active,
                        ])>
                        <x-admin.icon :name="$item['icon']" />
                        {{ __($item['label']) }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="lg:pl-64">
            <div class="sticky top-0 z-20">
            <x-admin.impersonation-bar />
            <header class="flex h-16 items-center gap-3 border-b border-neutral-200 bg-white/95 px-4 backdrop-blur sm:px-6">
                <button type="button" x-on:click="open = true" x-bind:aria-expanded="open" aria-controls="sidebar"
                    class="-ml-2 rounded-lg p-2 text-neutral-700 hover:bg-neutral-100 lg:hidden">
                    <x-admin.icon name="menu" />
                    <span class="sr-only">{{ __('admin.layout.open_menu') }}</span>
                </button>

                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                    class="ml-auto flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-neutral-600 hover:bg-neutral-100">
                    <x-admin.icon name="external" class="size-4!" />
                    <span class="max-sm:sr-only">{{ __('admin.layout.view_site') }}</span>
                </a>

                <div x-data="{ account: false }" x-on:click.outside="account = false" x-on:keydown.escape="account = false" class="relative">
                    <button type="button" x-on:click="account = ! account" x-bind:aria-expanded="account"
                        class="flex items-center gap-2.5 rounded-lg p-1.5 hover:bg-neutral-100">
                        <span class="flex size-8 items-center justify-center rounded-full bg-neutral-900 text-sm font-semibold text-white" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <span class="max-w-40 truncate text-sm font-medium max-sm:sr-only">{{ $user->name }}</span>
                    </button>

                    <div x-cloak x-show="account" x-transition class="absolute right-0 mt-2 w-60 rounded-xl border border-neutral-200 bg-white p-1.5 shadow-lg">
                        <div class="border-b border-neutral-100 px-3 py-2">
                            <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                            <p class="truncate text-xs text-neutral-500">{{ $user->role->label() }} · {{ $user->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="pt-1">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm hover:bg-neutral-100">
                                <x-admin.icon name="logout" class="size-4!" />
                                {{ __('admin.auth.sign_out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </header>
            </div>

            <main id="content" class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:py-8">
                <x-admin.flash />

                <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight">{{ $title }}</h1>
                        @if ($subtitle)
                            <p class="mt-1 text-sm text-neutral-600">{{ $subtitle }}</p>
                        @endif
                    </div>
                    @isset($actions)
                        <div class="flex flex-wrap gap-2">{{ $actions }}</div>
                    @endisset
                </div>

                {{ $slot }}
            </main>
        </div>
    </div>
</x-layouts.admin>
