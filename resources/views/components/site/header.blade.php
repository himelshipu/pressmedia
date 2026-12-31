@props(['menu', 'pages', 'current' => null])
@php
    $inline = $menu->take(10);
    $more = $menu->slice(10);
    $links = ['contact', 'advertise'];
    $today = now();
    $item = 'relative flex h-12 shrink-0 items-center whitespace-nowrap font-semibold hover:text-brand-ink';
    $active = 'text-brand-ink after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-brand-ink';
@endphp
<header x-data="{ drawer: false }" x-on:keydown.escape.window="drawer = false">
    <div class="hidden border-b border-neutral-200 text-sm text-neutral-600 lg:block dark:border-neutral-800 dark:text-neutral-400">
        <div class="shell flex h-10 items-center justify-between gap-4">
            <p>{{ \App\Support\BanglaDate::full($today) }} <span class="mx-1.5">·</span> {{ \App\Support\BanglaDate::bongabdo($today) }}</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('archive') }}" class="hover:text-brand-ink">{{ __('site.archive') }}</a>
                @foreach ($pages->whereIn('slug', $links) as $page)
                    <a href="{{ route('page', $page->slug) }}" class="hover:text-brand-ink">{{ $page->title }}</a>
                @endforeach
                <x-site.tools />
            </div>
        </div>
    </div>

    <div class="border-b border-neutral-200 lg:border-b-2 lg:border-ink dark:border-neutral-800 lg:dark:border-neutral-600">
        <div class="shell flex h-16 items-center justify-between gap-4 lg:h-24">
            <button type="button" x-on:click="drawer = true" class="-ml-2 p-2 lg:hidden" aria-label="{{ __('site.open_menu') }}" x-bind:aria-expanded="drawer">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" /></svg>
            </button>
            <div class="text-center lg:text-left">
                <x-site.logo class="text-2xl lg:text-4xl" />
                @if ($tagline = setting('tagline'))
                    <p class="hidden text-sm text-neutral-500 lg:block">{{ $tagline }}</p>
                @endif
            </div>
            <a href="{{ route('archive') }}" class="-mr-2 p-2 lg:hidden" aria-label="{{ __('site.archive') }}">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M3 10h18M8 3v4M16 3v4" /></svg>
            </a>
        </div>
    </div>

    <nav aria-label="{{ __('site.sections') }}" class="border-b border-neutral-200 dark:border-neutral-800">
        <div class="shell flex items-center gap-5">
            <div class="flex min-w-0 flex-1 gap-5 overflow-x-auto [scrollbar-width:none]">
                <a href="{{ route('home') }}" @class([$item, $active => request()->routeIs('home')])>{{ __('site.home') }}</a>
                @foreach ($inline as $category)
                    <a href="{{ route('category', $category->slug) }}" @class([$item, $active => $current === $category->id])>{{ $category->name }}</a>
                @endforeach
                @foreach ($more as $category)
                    <a href="{{ route('category', $category->slug) }}" @class([$item, 'lg:hidden', $active => $current === $category->id])>{{ $category->name }}</a>
                @endforeach
            </div>
            @if ($more->isNotEmpty())
                <div x-data="{ open: false }" class="relative hidden lg:block" x-on:click.outside="open = false">
                    <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open" class="{{ $item }}">{{ __('site.more') }} ▾</button>
                    <ul x-cloak x-show="open" class="absolute right-0 z-30 min-w-44 rounded-lg border border-neutral-200 bg-white py-2 shadow-lg dark:border-neutral-700 dark:bg-neutral-900">
                        @foreach ($more as $category)
                            <li><a href="{{ route('category', $category->slug) }}" class="block px-4 py-2 hover:bg-neutral-100 dark:hover:bg-neutral-800">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </nav>

    {{-- Phone and tablet drawer. --}}
    <div x-cloak x-show="drawer" class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true" aria-label="{{ __('site.sections') }}">
        <div class="absolute inset-0 bg-black/50" x-on:click="drawer = false" x-show="drawer" x-transition.opacity></div>
        <div class="relative flex h-full w-72 max-w-[85%] flex-col overflow-y-auto bg-white p-5 shadow-xl dark:bg-neutral-900" x-show="drawer"
            x-transition:enter="transition duration-200" x-transition:enter-start="-translate-x-full" x-transition:leave="transition duration-150" x-transition:leave-end="-translate-x-full">
            <div class="flex items-center justify-between">
                <x-site.logo class="text-2xl" />
                <button type="button" x-on:click="drawer = false" class="p-2 text-2xl leading-none" aria-label="{{ __('site.close_menu') }}">×</button>
            </div>
            <p class="mt-2 text-sm text-neutral-500">{{ \App\Support\BanglaDate::full($today) }}<br>{{ \App\Support\BanglaDate::bongabdo($today) }}</p>
            <x-site.tools class="mt-4 text-sm" />

            <ul class="mt-4 divide-y divide-neutral-100 dark:divide-neutral-800">
                @foreach ($menu as $category)
                    <li class="py-2.5">
                        <a href="{{ route('category', $category->slug) }}" class="font-semibold">{{ $category->name }}</a>
                        @if ($category->children->isNotEmpty())
                            <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-neutral-500">
                                @foreach ($category->children as $child)
                                    <a href="{{ route('category', $child->slug) }}">{{ $child->name }}</a>
                                @endforeach
                            </div>
                        @endif
                    </li>
                @endforeach
                @feature('reporters_page')
                    <li class="py-2.5"><a href="{{ route('reporters') }}">{{ __('site.reporters') }}</a></li>
                @endfeature
                <li class="py-2.5"><a href="{{ route('archive') }}">{{ __('site.archive') }}</a></li>
            </ul>
        </div>
    </div>
</header>
