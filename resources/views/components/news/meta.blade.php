@props(['news'])
<p {{ $attributes->class('text-sm text-neutral-500 dark:text-neutral-400') }}>
    @if ($byline = $news->reporter?->name ?? $news->byline_text)
        {{ $byline }} <span aria-hidden="true">·</span>
    @endif
    <time datetime="{{ $news->published_at->toIso8601String() }}">{{ \App\Support\BanglaDate::ago($news->published_at) }}</time>
</p>
