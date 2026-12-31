{{-- The stories of a section in one of its styles. --}}
@props(['news', 'style' => 'grid'])
@php $first = $news->first(); @endphp
@if ($style === 'big-left')
    <div class="bigleft">
        <article class="main card linked">
            <x-news.image :media="$first->thumbnail" :alt="$first->title" :width="800" :seed="$first->id" />
            <h3><a href="{{ $first->url() }}" class="stretch">{{ $first->title }}</a></h3>
            <p>{{ $first->excerpt }}</p>
        </article>
        <x-news.stack :items="$news->slice(1)" time />
    </div>
@elseif ($style === 'list')
    <div class="column">
        <article class="feature linked">
            <x-news.image :media="$first->thumbnail" :alt="$first->title" :width="400" :seed="$first->id" />
            <h3><a href="{{ $first->url() }}" class="stretch">{{ $first->title }}</a></h3>
        </article>
        <x-news.stack :items="$news->slice(1)" :images="false" />
    </div>
@elseif ($style === 'opinion')
    <div class="opinions">
        @foreach ($news as $item)
            <article class="o linked">
                @if ($item->reporter)
                    <x-news.avatar :reporter="$item->reporter" :size="56" class="av" />
                @else
                    <span class="av ph g{{ $item->id % 8 + 1 }} block" aria-hidden="true"></span>
                @endif
                <h3><a href="{{ $item->url() }}" class="stretch">{{ $item->title }}</a></h3>
                <div class="muted small">{{ implode(' · ', array_filter([$item->reporter?->name ?? $item->byline_text, $item->reporter?->designation])) }}</div>
            </article>
        @endforeach
    </div>
@else
    <div class="row4 rows-sm">
        @foreach ($news as $item)
            <x-news.card :news="$item" excerpt />
        @endforeach
    </div>
@endif
