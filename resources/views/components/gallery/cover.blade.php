{{-- The picture that stands for a gallery: its cover, else the first video's frame. --}}
@props(['gallery', 'width' => 400])
@php $video = $gallery->items[0]['youtube'] ?? null; @endphp
@if ($gallery->cover || ! $video)
    <x-image :media="$gallery->cover" :alt="$gallery->title" :width="$width" :seed="$gallery->id" />
@else
    <span class="ph r169 has-img">
        <img src="{{ \App\Support\YouTube::thumbnail($video) }}" alt="{{ $gallery->title }}" width="480" height="360" loading="lazy" decoding="async">
    </span>
@endif
