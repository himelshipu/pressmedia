{{-- A row of a long list: picture, section, headline, summary and byline. --}}
@props(['news', 'level' => 3])
<article {{ $attributes->class('item linked') }}>
    <x-news.image :media="$news->thumbnail" :alt="$news->title" :width="400" :seed="$news->id" />
    <div>
        <div class="cat">{{ $news->category->name }}</div>
        <h{{ $level }}><a href="{{ $news->url() }}" class="stretch">{{ $news->title }}</a></h{{ $level }}>
        @if ($news->excerpt)
            <p class="clamp2">{{ $news->excerpt }}</p>
        @endif
        <div class="meta">
            @if ($news->reporter)
                <x-news.avatar :reporter="$news->reporter" :size="24" />
            @endif
            <x-news.meta :news="$news" />
        </div>
    </div>
</article>
