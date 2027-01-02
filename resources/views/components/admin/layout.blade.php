{{--
    The admin shell. A dark rail on large screens, a thumb bar on phones.
    "focus" drops both, for the writing screen, which brings its own header.
--}}
@props(['title', 'subtitle' => null, 'focus' => false])
@php
    $user = auth()->user();
    $menu = app(\App\Support\AdminMenu::class)->for($user);
    $isActive = fn (array $item): bool => request()->routeIs($item['route'], \Illuminate\Support\Str::beforeLast($item['route'], '.index').'.*');
    $tabs = array_values(array_filter($menu, fn (array $item) => in_array($item['route'], ['admin.dashboard', 'admin.news.index'], true)));
@endphp
<x-layouts.admin :title="$title">
    <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:shadow">
        {{ __('admin.layout.skip') }}
    </a>

    @if ($focus)
        <x-admin.impersonation-bar />
        <main id="content">{{ $slot }}</main>
    @else
        <div x-data="{ open: false }"
            x-effect="document.documentElement.classList.toggle('max-lg:overflow-hidden', open)"
            x-on:keydown.escape.window="open = false">

            <div x-cloak x-show="open" x-transition.opacity x-on:click="open = false" class="fixed inset-0 z-30 bg-neutral-950/50 lg:hidden"></div>

            {{-- The rail; on phones the same list rises as a sheet. --}}
            <aside id="sidebar" x-bind:class="open && 'max-lg:visible! max-lg:translate-y-0!'"
                class="fixed z-40 flex flex-col bg-neutral-950 text-neutral-300 transition-[translate,visibility] duration-200
                    max-lg:invisible max-lg:inset-x-0 max-lg:bottom-0 max-lg:max-h-[85dvh] max-lg:translate-y-full max-lg:rounded-t-xl
                    lg:inset-y-0 lg:left-0 lg:w-56">
                <div class="flex h-14 shrink-0 items-center justify-between gap-2 px-5">
                    <a href="{{ route('admin.dashboard') }}" class="truncate font-serif text-lg font-bold text-white">{{ site_name() }}</a>
                    <button type="button" x-on:click="open = false" class="-mr-2 p-2 hover:text-white lg:hidden">
                        <x-admin.icon name="close" />
                        <span class="sr-only">{{ __('admin.layout.close_menu') }}</span>
                    </button>
                </div>

                <nav aria-label="{{ __('admin.layout.main_menu') }}" class="flex-1 overflow-y-auto py-2 max-lg:grid max-lg:grid-cols-2">
                    @foreach ($menu as $item)
                        <a href="{{ route($item['route']) }}" @if ($isActive($item)) aria-current="page" @endif
                            @class([
                                'flex items-center gap-3 border-l-2 px-[1.125rem] py-2 text-sm max-lg:py-3',
                                'border-white bg-white/10 font-semibold text-white' => $isActive($item),
                                'border-transparent hover:bg-white/5 hover:text-white' => ! $isActive($item),
                            ])>
                            <x-admin.icon :name="$item['icon']" class="size-[1.125rem]! opacity-70" />
                            {{ __($item['label']) }}
                        </a>
                    @endforeach
                </nav>

                <div class="shrink-0 border-t border-white/10 px-5 py-3 max-lg:pb-6">
                    <div class="flex items-center gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                            <p class="truncate text-xs text-neutral-400" title="{{ $user->email }}">{{ $user->role->label() }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 hover:text-white" title="{{ __('admin.auth.sign_out') }}">
                                <x-admin.icon name="logout" />
                                <span class="sr-only">{{ __('admin.auth.sign_out') }}</span>
                            </button>
                        </form>
                    </div>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1.5 text-xs text-neutral-400 hover:text-white">
                        <x-admin.icon name="external" class="size-3.5!" />
                        {{ __('admin.layout.view_site') }}
                    </a>
                </div>
            </aside>

            <div class="lg:pl-56">
                <x-admin.impersonation-bar />

                <header class="sticky top-0 z-20 flex min-h-14 flex-wrap items-center justify-between gap-x-4 gap-y-2 border-b border-neutral-200 bg-white px-4 py-2 lg:px-8">
                    <h1 class="text-lg font-semibold tracking-tight">{{ $title }}</h1>
                    @isset($actions)
                        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
                    @endisset
                </header>

                <main id="content" class="px-4 pt-4 pb-28 lg:px-8 lg:pt-6 lg:pb-12">
                    <x-admin.flash />
                    @if ($subtitle)
                        <p class="mb-4 max-w-3xl text-sm text-neutral-500">{{ $subtitle }}</p>
                    @endif

                    {{ $slot }}
                </main>
            </div>

            <nav aria-label="{{ __('admin.layout.quick_menu') }}"
                class="fixed inset-x-0 bottom-0 z-20 flex border-t border-neutral-200 bg-white pb-[env(safe-area-inset-bottom)] text-[11px] font-medium text-neutral-500 lg:hidden">
                @foreach ($tabs as $item)
                    <a href="{{ route($item['route']) }}" @class(['flex flex-1 flex-col items-center gap-1 py-2', 'text-neutral-950' => $isActive($item)])>
                        <x-admin.icon :name="$item['icon']" />
                        {{ __($item['label']) }}
                    </a>
                @endforeach
                @can('create', \App\Models\News::class)
                    <a href="{{ route('admin.news.create') }}" class="flex flex-1 flex-col items-center gap-1 py-2 font-semibold text-brand">
                        <x-admin.icon name="pen" />
                        {{ __('admin.layout.write') }}
                    </a>
                @endcan
                <button type="button" x-on:click="open = true" x-bind:aria-expanded="open" aria-controls="sidebar" class="flex flex-1 flex-col items-center gap-1 py-2">
                    <x-admin.icon name="menu" />
                    {{ __('admin.layout.menu') }}
                </button>
            </nav>
        </div>
    @endif
</x-layouts.admin>
