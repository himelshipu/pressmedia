{{-- Small picture beside the headline, under the second lead. --}}
@props(['news', 'level' => 3])
<article {{ $attributes->class('mini linked') }}>
    <x-news.image :media="$news->thumbnail" :alt="$news->title" :width="150" ratio="4/3" :seed="$news->id" />
    <h{{ $level }}><a href="{{ $news->url() }}" class="stretch">{{ $news->title }}</a></h{{ $level }}>
</article>
