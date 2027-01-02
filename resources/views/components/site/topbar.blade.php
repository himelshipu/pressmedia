@props(['pages'])
<div class="topbar">
    <div class="wrap">
        <div class="r">
            <span>{{ \App\Support\BanglaDate::full(now()) }} &nbsp;·&nbsp; {{ \App\Support\BanglaDate::bongabdo(now()) }}</span>
            @feature('prayer_time')
                <x-site.prayer-times />
            @endfeature
        </div>
        <div class="r">
            <a href="{{ route('archive') }}">{{ __('site.archive') }}</a>
            @foreach (['advertise', 'contact'] as $slug)
                @if ($page = $pages->firstWhere('slug', $slug))
                    <a href="{{ route('page', $page->slug) }}">{{ $page->title }}</a>
                @endif
            @endforeach
            <x-site.tools />
        </div>
    </div>
</div>
