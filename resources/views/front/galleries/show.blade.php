<x-layouts.site :title="$gallery->title" :image="$gallery->cover?->socialUrl()">
    <article class="wrap mt gallery">
        <p class="chip inline-block"><a href="{{ route($type->route()) }}">{{ __('site.'.$type->route()) }}</a></p>
        <h1>{{ $gallery->title }}</h1>
        <p class="muted small">{{ \App\Support\BanglaDate::full($gallery->published_at) }}</p>

        @foreach ($gallery->items as $item)
            @if ($type === \App\Enums\GalleryType::Video)
                {{-- YouTube is loaded only when the reader presses play. --}}
                <figure x-data="{ playing: false }">
                    <div class="frame">
                        <template x-if="playing">
                            <iframe src="https://www.youtube-nocookie.com/embed/{{ $item['youtube'] }}?autoplay=1&rel=0" title="{{ $item['caption'] ?: $gallery->title }}"
                                allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                        </template>
                        <button type="button" x-show="! playing" x-on:click="playing = true" aria-label="{{ __('site.play') }}: {{ $item['caption'] ?: $gallery->title }}">
                            <img src="{{ \App\Support\YouTube::thumbnail($item['youtube']) }}" alt="" width="480" height="360" @if (! $loop->first) loading="lazy" @endif>
                            <span aria-hidden="true">▶</span>
                        </button>
                    </div>
                    @if ($item['caption'])<figcaption>{{ $item['caption'] }}</figcaption>@endif
                </figure>
            @elseif ($photo = $media[$item['media']] ?? null)
                <figure>
                    <img src="{{ $photo->url() }}" @if ($photo->srcset()) srcset="{{ $photo->srcset() }}" sizes="(max-width: 900px) 100vw, 860px" @endif
                        alt="{{ $photo->alt ?? $item['caption'] }}" width="{{ $photo->width }}" height="{{ $photo->height }}" @if (! $loop->first) loading="lazy" @endif>
                    @if ($item['caption'])<figcaption>{{ $item['caption'] }}</figcaption>@endif
                </figure>
            @endif
        @endforeach

        <div class="share-row">
            <x-news.share :url="$gallery->url()" :title="$gallery->title" />
        </div>
    </article>

    @if ($others->isNotEmpty())
        <div class="wrap mt">
            <x-site.section-header :title="__('site.more')" :url="route($type->route())" />
            <div class="row4 rows-sm">
                @foreach ($others as $other)
                    <x-gallery.card :gallery="$other" />
                @endforeach
            </div>
        </div>
    @endif
</x-layouts.site>
