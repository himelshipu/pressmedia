{{-- A picture in a fixed shape; a gradient, chosen by "seed", when there is none. --}}
@props(['media' => null, 'alt' => '', 'width' => 800, 'ratio' => '16/9', 'priority' => false, 'seed' => 0])
@php
    $shape = ['16/9' => 'r169', '4/3' => 'r43', '1/1' => 'r11'][$ratio] ?? 'r169';
    $height = (int) round($width * ['r169' => 9 / 16, 'r43' => 3 / 4, 'r11' => 1][$shape]);
@endphp
<span {{ $attributes->class(['ph', $shape, $media ? 'has-img' : 'g'.($seed % 8 + 1)]) }}>
    @if ($media)
        <img src="{{ $media->url($width <= 150 ? 150 : ($width <= 400 ? 400 : ($width <= 800 ? 800 : 1200))) }}" alt="{{ $media->alt ?? $alt }}"
            width="{{ $width }}" height="{{ $height }}" @if ($priority) fetchpriority="high" @else loading="lazy" @endif>
    @endif
</span>
