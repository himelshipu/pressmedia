@props(['menu', 'pages', 'current' => null])
<header x-data="{ drawer: false }" x-on:keydown.escape.window="drawer = false">
    <x-site.topbar :pages="$pages" />
    <x-site.masthead />
    <x-site.menu :menu="$menu" :current="$current" />

    {{-- Phones and tablets. --}}
    <div class="mh">
        <button type="button" x-on:click="drawer = true" aria-label="{{ __('site.open_menu') }}" x-bind:aria-expanded="drawer"><span class="burger"></span></button>
        <x-site.logo />
        <a href="{{ route('search') }}" class="icon search" aria-label="{{ __('site.search') }}"></a>
    </div>
    <nav class="mnav" aria-label="{{ __('site.sections') }}">
        <a href="{{ route('home') }}" @class(['on' => request()->routeIs('home')])>{{ __('site.home') }}</a>
        @foreach ($menu as $category)
            <a href="{{ $category['url'] }}" @class(['on' => $category['id'] && $current === $category['id']])>{{ $category['name'] }}</a>
        @endforeach
    </nav>

    <div x-cloak x-show="drawer" class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true" aria-label="{{ __('site.sections') }}">
        <div class="absolute inset-0 bg-black/50" x-on:click="drawer = false" x-show="drawer" x-transition.opacity></div>
        <div class="relative flex h-full w-72 max-w-[85%] flex-col overflow-y-auto bg-[var(--bg)] p-5 shadow-xl" x-show="drawer"
            x-transition:enter="transition duration-200" x-transition:enter-start="-translate-x-full" x-transition:leave="transition duration-150" x-transition:leave-end="-translate-x-full">
            <div class="flex items-center justify-between">
                <x-site.logo class="text-[26px]!" />
                <button type="button" x-on:click="drawer = false" class="p-2 text-2xl leading-none" aria-label="{{ __('site.close_menu') }}">×</button>
            </div>
            <p class="muted small mt-2">{{ \App\Support\BanglaDate::full(now()) }}<br>{{ \App\Support\BanglaDate::bongabdo(now()) }}</p>
            <div class="mt-4 flex flex-wrap gap-2"><x-site.tools /></div>
            @feature('prayer_time')
                <x-site.prayer-times class="in-drawer" />
            @endfeature

            <ul class="mt-4 divide-y divide-[var(--line)]">
                @foreach ($menu as $category)
                    <li class="py-2.5">
                        <a href="{{ $category['url'] }}" class="font-semibold">{{ $category['name'] }}</a>
                        @if ($category['children'])
                            <div class="muted mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm">
                                @foreach ($category['children'] as $child)
                                    <a href="{{ $child['url'] }}">{{ $child['name'] }}</a>
                                @endforeach
                            </div>
                        @endif
                    </li>
                @endforeach
                @feature('reporters_page')
                    <li class="py-2.5"><a href="{{ route('reporters') }}">{{ __('site.reporters') }}</a></li>
                @endfeature
                <li class="py-2.5"><a href="{{ route('archive') }}">{{ __('site.archive') }}</a></li>
                @foreach ($pages->whereIn('slug', ['advertise', 'contact']) as $page)
                    <li class="py-2.5"><a href="{{ route('page', $page->slug) }}">{{ $page->title }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</header>
