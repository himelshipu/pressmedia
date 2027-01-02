{{--
    The admin shell of docs/design/admin: a dark rail from 768px up, a tab bar
    on phones. "bare" leaves out the page heading, for screens that bring their own.
--}}
@props(['title', 'subtitle' => null, 'heading' => null, 'bare' => false, 'tabbar' => true])
@php
    $user = auth()->user();
    $menu = collect(app(\App\Support\AdminMenu::class)->for($user));
    $isActive = fn (array $item): bool => request()->routeIs($item['route'], \Illuminate\Support\Str::beforeLast($item['route'], '.index').'.*');
    $initial = mb_substr($user->name, 0, 1);
    $canWrite = $user->can('create', \App\Models\News::class);
    $tabs = array_values(array_filter([
        ['label' => __('admin.layout.tabs.home'), 'route' => 'admin.dashboard', 'icon' => 'house'],
        ['label' => __('admin.layout.tabs.news'), 'route' => 'admin.news.index', 'icon' => 'news'],
        $canWrite ? ['label' => __('admin.layout.tabs.post'), 'route' => \Illuminate\Support\Facades\Route::has('admin.quick-post') ? 'admin.quick-post' : 'admin.news.create', 'icon' => 'post'] : null,
        feature('live') && $user->can('live-updates.create') ? ['label' => __('admin.layout.tabs.live'), 'route' => 'admin.live.index', 'icon' => 'live'] : null,
    ]));
@endphp
<x-layouts.admin :title="$title">
    <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:shadow">
        {{ __('admin.layout.skip') }}
    </a>

    <div x-data="{ open: false }"
        x-effect="document.documentElement.classList.toggle('max-md:overflow-hidden', open)"
        x-on:keydown.escape.window="open = false">

        <div x-cloak x-show="open" x-transition.opacity x-on:click="open = false" class="fixed inset-0 z-30 bg-neutral-950/50 md:hidden"></div>

        {{-- The rail; on phones the same list rises as a sheet. --}}
        <aside id="sidebar" x-bind:class="open && 'max-md:visible! max-md:translate-y-0!'"
            class="fixed z-40 flex flex-col gap-1 bg-rail px-3.5 py-5 text-rail-ink transition-[translate,visibility] duration-200
                max-md:invisible max-md:inset-x-0 max-md:bottom-0 max-md:max-h-[85dvh] max-md:translate-y-full max-md:rounded-t-2xl
                md:inset-y-0 md:left-0 md:w-[var(--rail)] md:transition-[width]">
            <div class="rail-brand flex items-center gap-2.5 px-2.5 pb-3.5">
                <span class="flex size-[34px] shrink-0 items-center justify-center rounded-[9px] bg-brand font-serif text-[17px] font-bold text-white" aria-hidden="true">{{ mb_substr(site_name(), 0, 1) }}</span>
                <a href="{{ route('admin.dashboard') }}" class="rail-text min-w-0 flex-1">
                    <span class="block truncate font-serif text-base leading-tight font-bold text-white">{{ site_name() }}</span>
                    <span class="block text-[11px] tracking-[0.4px]">{{ __('admin.layout.product') }}</span>
                </a>
                <button type="button" x-data="{ narrow: document.documentElement.classList.contains('rail-collapsed') }"
                    x-on:click="narrow = document.documentElement.classList.toggle('rail-collapsed'); localStorage.setItem('rail', narrow ? '1' : '0')"
                    x-bind:aria-pressed="narrow" title="{{ __('admin.layout.collapse') }}"
                    class="flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-lg hover:bg-rail-hover hover:text-white max-md:hidden">
                    <x-admin.icon name="sidebar" /><span class="sr-only">{{ __('admin.layout.collapse') }}</span>
                </button>
                <button type="button" x-on:click="open = false" class="p-2 hover:text-white md:hidden">
                    <x-admin.icon name="close" />
                    <span class="sr-only">{{ __('admin.layout.close_menu') }}</span>
                </button>
            </div>

            <nav aria-label="{{ __('admin.layout.main_menu') }}" class="flex min-h-0 flex-1 flex-col gap-0.5 overflow-y-auto [@media(max-height:760px)]:gap-0 [scrollbar-width:none]">
                @foreach ($menu->groupBy(fn (array $item) => $item['group'] ?? '') as $group => $items)
                    @if ($group !== '')
                        <p class="rail-group px-3 pt-4 pb-1.5 text-[11px] tracking-[0.8px] text-rail-label uppercase [@media(max-height:860px)]:pt-2.5 [@media(max-height:860px)]:pb-1 [@media(max-height:760px)]:pt-1.5 [@media(max-height:760px)]:pb-0">{{ __('admin.menu_groups.'.$group) }}</p>
                    @endif
                    @foreach ($items as $item)
                        <a href="{{ route($item['route']) }}" title="{{ __($item['label']) }}" @if ($isActive($item)) aria-current="page" @endif
                            @class([
                                'rail-item relative flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 leading-[18px] [@media(max-height:860px)]:py-2 [@media(max-height:760px)]:py-[5px] [@media(max-height:690px)]:py-1',
                                'bg-brand font-semibold text-white' => $isActive($item),
                                'hover:bg-rail-hover hover:text-white' => ! $isActive($item),
                            ])>
                            <x-admin.icon :name="$item['icon']" />
                            <span class="rail-text truncate">{{ __($item['label']) }}</span>
                            @if ($item['route'] === 'admin.news.index' && $draftsWaiting > 0)
                                <span class="rail-text ml-auto rounded-full bg-rail-line px-2 py-px text-xs text-white">{{ trans_choice('admin.layout.drafts', $draftsWaiting) }}</span>
                            @elseif ($item['route'] === 'admin.live.index' && $liveRunning)
                                <span class="rail-dot ml-auto size-2 rounded-full bg-alert"><span class="sr-only">{{ __('admin.layout.live_now') }}</span></span>
                            @endif
                        </a>
                    @endforeach
                @endforeach
            </nav>

            <div class="relative mt-auto border-t border-rail-line pt-1 max-md:pb-4" x-data="{ card: false }" x-on:keydown.escape="card = false" x-on:click.outside="card = false">
                <div x-cloak x-show="card" x-transition class="absolute bottom-full left-0 z-10 mb-1 w-full min-w-44 rounded-[10px] bg-rail-hover p-1 shadow-lg">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-2.5 rounded-lg px-3 py-2 hover:bg-rail-line hover:text-white">
                        <x-admin.icon name="external" class="size-4!" /> {{ __('admin.layout.view_site') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-3 py-2 hover:bg-rail-line hover:text-white">
                            <x-admin.icon name="logout" class="size-4!" /> {{ __('admin.auth.sign_out') }}
                        </button>
                    </form>
                </div>
                <button type="button" x-on:click="card = ! card" x-bind:aria-expanded="card" class="rail-item flex w-full cursor-pointer items-center gap-2.5 rounded-lg p-3 text-left hover:bg-rail-hover [@media(max-height:860px)]:py-2">
                    <span class="flex size-[34px] shrink-0 items-center justify-center rounded-full bg-amber-500 font-bold text-[#111]" aria-hidden="true">{{ $initial }}</span>
                    <span class="rail-text min-w-0">
                        <span class="block truncate font-semibold text-white">{{ $user->name }}</span>
                        <span class="block truncate text-xs" title="{{ $user->email }}">{{ $user->role->label() }}</span>
                    </span>
                </button>
            </div>
        </aside>

        <div class="transition-[padding] md:pl-[var(--rail)]">
            <header class="flex items-center justify-between gap-3 bg-rail px-[18px] pt-4 pb-3.5 text-white md:hidden">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                    <span class="flex size-[30px] shrink-0 items-center justify-center rounded-lg bg-brand font-serif font-bold" aria-hidden="true">{{ mb_substr(site_name(), 0, 1) }}</span>
                    <b class="truncate font-serif text-base">{{ site_name() }}</b>
                </a>
                <button type="button" x-on:click="open = true" x-bind:aria-expanded="open" aria-controls="sidebar"
                    class="flex size-[30px] shrink-0 items-center justify-center rounded-full bg-amber-500 font-bold text-[#111]">
                    <span aria-hidden="true">{{ $initial }}</span><span class="sr-only">{{ __('admin.layout.menu') }}</span>
                </button>
            </header>

            <x-admin.impersonation-bar />

            <main id="content" @class(['max-md:pb-24', 'flex flex-col gap-4 px-[18px] pt-4 md:gap-5 md:px-9 md:pt-7 md:pb-10' => ! $bare])>
                @unless ($bare)
                    <header class="flex flex-wrap items-center justify-between gap-4">
                        <div class="min-w-0">
                            <h1 class="text-xl leading-normal font-bold tracking-[-0.3px] md:text-[26px]">{{ $heading ?? $title }}</h1>
                            @if ($subtitle)
                                <p class="mt-1 text-neutral-500">{{ $subtitle }}</p>
                            @endif
                        </div>
                        @isset($actions)
                            <div class="flex flex-wrap items-center gap-2.5">{{ $actions }}</div>
                        @endisset
                    </header>
                    <x-admin.flash />
                @endunless

                {{ $slot }}
            </main>
            <x-admin.confirm-delete />
        </div>

        <nav @if (! $tabbar) hidden @endif aria-label="{{ __('admin.layout.quick_menu') }}"
            class="fixed inset-x-0 bottom-0 z-20 flex [&[hidden]]:hidden justify-around border-t border-rule bg-white pt-2 pb-[max(1.125rem,env(safe-area-inset-bottom))] text-[11px] text-neutral-500 md:hidden">
            @foreach ($tabs as $item)
                @php $current = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" @if ($current) aria-current="page" @endif
                    @class(['flex flex-1 flex-col items-center gap-[3px]', 'font-bold text-brand' => $current])>
                    <x-admin.icon :name="$item['icon']" class="size-5!" />
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</x-layouts.admin>
