@props(['media' => null, 'alt' => '', 'width' => 800, 'ratio' => '16/9', 'priority' => false])
@php $height = (int) round($width * ($ratio === '4/3' ? 3 / 4 : 9 / 16)); @endphp
<span {{ $attributes->class(['block overflow-hidden rounded-md bg-neutral-100 dark:bg-neutral-800', $ratio === '4/3' ? 'aspect-4/3' : 'aspect-video']) }}>
    @if ($media)
        <img src="{{ $media->url($width <= 150 ? 150 : ($width <= 400 ? 400 : ($width <= 800 ? 800 : 1200))) }}" alt="{{ $media->alt ?? $alt }}"
            width="{{ $width }}" height="{{ $height }}" @if ($priority) fetchpriority="high" @else loading="lazy" @endif
            class="size-full object-cover">
    @endif
</span>
