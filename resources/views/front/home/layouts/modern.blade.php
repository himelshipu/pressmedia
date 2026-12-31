{{-- One large story beside the tinted tabs rail, then a full-width row of cards. --}}
<section class="modern">
    <x-news.lead :news="$news->first()" />

    @if ($rail)
        <x-home.rail :blocks="$rail" class="rail" />
    @endif
</section>

@if ($news->count() > 1)
    <div @class(['mt rows-sm', $news->count() === 4 ? 'row3' : 'row4'])>
        @foreach ($news->slice(1) as $item)
            <x-news.card :news="$item" excerpt />
        @endforeach
    </div>
@endif
