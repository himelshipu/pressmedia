{{-- The desktop menu. What does not fit goes under "more". --}}
@props(['menu', 'current' => null])
@php
    $inline = $menu->take(10);
    $more = $menu->slice(10);
@endphp
<nav class="main" aria-label="{{ __('site.sections') }}">
    <div class="wrap">
        <ul class="menu">
            <li @class(['on' => request()->routeIs('home')])><a href="{{ route('home') }}">{{ __('site.home') }}</a></li>
            @foreach ($inline as $category)
                <li @class(['on' => $current === $category->id])><a href="{{ route('category', $category->slug) }}">{{ $category->name }}</a></li>
            @endforeach
            <li x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape="open = false">
                <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open">{{ __('site.more') }} ▾</button>
                <ul x-cloak x-show="open" class="drop">
                    @foreach ($more as $category)
                        <li><a href="{{ route('category', $category->slug) }}">{{ $category->name }}</a></li>
                    @endforeach
                    @feature('reporters_page')
                        <li><a href="{{ route('reporters') }}">{{ __('site.reporters') }}</a></li>
                    @endfeature
                    <li><a href="{{ route('archive') }}">{{ __('site.archive') }}</a></li>
                </ul>
            </li>
        </ul>
        {{-- Leads to the date archive until search arrives (T5.6). --}}
        <a href="{{ route('archive') }}" class="icon search" aria-label="{{ __('site.archive') }}"></a>
    </div>
</nav>
