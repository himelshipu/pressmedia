{{-- "Reporter · 25 minutes ago". --}}
@props(['news'])
<div {{ $attributes->class('time') }}>
    @if ($byline = $news->reporter?->name ?? $news->byline_text)
        {{ $byline }} <span aria-hidden="true">·</span>
    @endif
    <time datetime="{{ $news->published_at->toIso8601String() }}">{{ \App\Support\BanglaDate::ago($news->published_at) }}</time>
</div>
