{{-- docs/design/html/home.html: lead, second column, tabs. --}}
<section @class(['lead', 'no-rail' => ! $rail])>
    <x-news.lead :news="$news->first()" />

    <div class="second">
        @foreach ($news->slice(1, 2) as $item)
            <x-news.card :news="$item" />
        @endforeach
        @foreach ($news->slice(3) as $item)
            <x-news.mini :news="$item" />
        @endforeach
    </div>

    @if ($rail)
        <x-home.rail :blocks="$rail" class="rail" />
    @endif
</section>
