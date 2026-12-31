{{-- A reserved advert space. Real adverts fill it from T6.1. --}}
@props(['width' => null, 'height' => 250, 'label' => null])
<div {{ $attributes->class('adbox') }} style="{{ $width ? "width: {$width}px; " : '' }}height: {{ $height }}px">
    {{ $label ?? __('site.ad', ['size' => \App\Support\BanglaDate::digits($width ?? 300).' × '.\App\Support\BanglaDate::digits($height)]) }}
</div>
