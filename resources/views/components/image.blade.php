{{--
    A picture in a fixed shape; a gradient, chosen by "seed", when there is none.
    "width" is about how wide it is drawn; the browser picks from the stored
    copies. "priority" is for the one picture at the top of a page.
--}}
@props(['media' => null, 'alt' => '', 'width' => 800, 'ratio' => '16/9', 'priority' => false, 'seed' => 0, 'sizes' => null])
@php
    $shape = ['16/9' => 'r169', '4/3' => 'r43', '1/1' => 'r11'][$ratio] ?? 'r169';
    $height = (int) round($width * ['r169' => 9 / 16, 'r43' => 3 / 4, 'r11' => 1][$shape]);
    $sizes ??= match (true) {
        $width >= 1200 => '(max-width: 767px) 100vw, 820px',
        $width >= 800 => '(max-width: 767px) 100vw, 660px',
        $width >= 400 => '(max-width: 767px) 50vw, 300px',
        default => '130px',
    };
@endphp
<span {{ $attributes->class(['ph', $shape, $media ? 'has-img' : 'g'.($seed % 8 + 1)]) }}>
    @if ($media)
        @php $srcset = $media->srcset(); @endphp
        <img src="{{ $media->url($width <= 150 ? 150 : ($width <= 400 ? 400 : ($width <= 800 ? 800 : 1200))) }}"
            @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
            alt="{{ $media->alt ?? $alt }}" width="{{ $width }}" height="{{ $height }}" decoding="async"
            @if ($priority) fetchpriority="high" @else loading="lazy" @endif>
    @endif
</span>
