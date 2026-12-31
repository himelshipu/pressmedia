{{-- A wide opening story, a row of cards, then the two lists side by side. --}}
@php $rest = $news->slice(1); @endphp
<section class="mag linked">
    <x-news.image :media="$news->first()->thumbnail" :alt="$news->first()->title" :width="1200" :seed="$news->first()->id" priority />
    <div>
        @if ($news->first()->shoulder)
            <div class="shoulder">{{ $news->first()->shoulder }}</div>
        @endif
        <h2><a href="{{ $news->first()->url() }}" class="stretch">{{ $news->first()->title }}</a></h2>
        <p>{{ $news->first()->excerpt }}</p>
        <x-news.meta :news="$news->first()" />
    </div>
</section>

@if ($rest->isNotEmpty())
    <div @class(['mt rows-sm', $rest->count() === 3 ? 'row3' : 'row4'])>
        @foreach ($rest as $item)
            <x-news.card :news="$item" excerpt />
        @endforeach
    </div>
@endif

@if ($rail)
    <div class="mt duo">
        @foreach ($rail as $block)
            <x-news.ranked :items="$block['news']->take(5)" :title="$block['section']->heading()" time />
        @endforeach
    </div>
@endif
