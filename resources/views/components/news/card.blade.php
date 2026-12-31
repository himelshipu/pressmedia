{{-- Picture above the headline: the second lead and grid cards. --}}
@props(['news', 'excerpt' => false, 'time' => false, 'level' => 3, 'priority' => false])
<article {{ $attributes->class('card linked') }}>
    <x-news.image :media="$news->thumbnail" :alt="$news->title" :width="400" :seed="$news->id" :priority="$priority" />
    <div>
        @if ($news->is_live)
            <span class="live">{{ __('site.live') }}</span>
        @endif
        <h{{ $level }}><a href="{{ $news->url() }}" class="stretch">{{ $news->title }}</a></h{{ $level }}>
        @if ($excerpt && $news->excerpt)
            <p class="clamp2">{{ $news->excerpt }}</p>
        @endif
        @if ($time)
            <x-news.meta :news="$news" />
        @endif
    </div>
</article>
