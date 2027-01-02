@props(['gallery'])
<article class="card linked">
    <x-gallery.cover :gallery="$gallery" />
    <div>
        <h3>
            <a href="{{ $gallery->url() }}" class="stretch">
                @if ($gallery->type === \App\Enums\GalleryType::Video)<span class="play" aria-hidden="true">▶</span> @endif{{ $gallery->title }}
            </a>
        </h3>
        <div class="muted small">{{ \App\Support\BanglaDate::full($gallery->published_at) }}</div>
    </div>
</article>
