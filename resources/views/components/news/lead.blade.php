{{-- The big story of a page. --}}
@props(['news', 'level' => 2])
<article {{ $attributes->class('lead-main linked') }}>
    <x-news.image :media="$news->thumbnail" :alt="$news->title" :width="1200" :seed="$news->id" priority />
    <h{{ $level }}><a href="{{ $news->url() }}" class="stretch">{{ $news->title }}</a></h{{ $level }}>
    @if ($news->excerpt)
        <p>{{ $news->excerpt }}</p>
    @endif
    <x-news.meta :news="$news" />
</article>
