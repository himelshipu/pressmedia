{{-- Picture on top. "lead" is the big version. --}}
@props(['news', 'lead' => false, 'excerpt' => false, 'priority' => false, 'level' => 3])
<article {{ $attributes->class('group relative') }}>
    <x-news.image :media="$news->thumbnail" :alt="$news->title" :width="$lead ? 1200 : 400" :priority="$priority" />
    @if ($news->shoulder && $lead)
        <p class="mt-3 text-sm font-semibold text-brand-ink">{{ $news->shoulder }}</p>
    @endif
    <h{{ $level }} @class(['headline mt-2', 'text-2xl leading-snug sm:text-3xl' => $lead, 'text-lg leading-7' => ! $lead])>
        <a href="{{ $news->url() }}" class="after:absolute after:inset-0">{{ $news->title }}</a>
    </h{{ $level }}>
    @if ($excerpt && $news->excerpt)
        <p class="mt-2 line-clamp-2 leading-7 text-neutral-600 dark:text-neutral-400">{{ $news->excerpt }}</p>
    @endif
    <x-news.meta :news="$news" class="mt-1.5" />
</article>
