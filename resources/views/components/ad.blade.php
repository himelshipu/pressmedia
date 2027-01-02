{{--
    The advert of one position, in a space of a fixed shape. Without an advert a
    live site shows nothing; a developer's machine shows where it would be.
    Extra classes place it in the page.
--}}
@props(['position'])
@php
    $position = \App\Enums\AdPosition::from($position);
    $ad = app(\App\Support\AdBoard::class)->for($position);
    $width = $position->width();
    $height = $position->height();
    $unit = $ad?->type === \App\Enums\AdType::AdSense ? \App\Models\Ad::adSenseUnit($ad->code) : null;
    $filled = $unit !== null || ($ad?->type === \App\Enums\AdType::Image && $ad->image !== null);
@endphp
@if ($filled)
    <div {{ $attributes->class('adbox adfilled') }} style="max-width: {{ $width }}px; width: 100%; height: auto">
        <span class="sr-only">{{ __('site.ad_inline') }}</span>
        @if ($unit)
            <ins class="adsbygoogle" data-adsense data-ad-client="{{ $unit['client'] }}" data-ad-slot="{{ $unit['slot'] }}" style="display: block; width: 100%; height: {{ $height }}px"></ins>
        @else
            @if ($ad->link) <a href="{{ $ad->link }}" target="_blank" rel="sponsored noopener"> @endif
            <img src="{{ $ad->image->url($width > 400 ? 1200 : 800) }}" alt="{{ $ad->image->alt ?? $ad->name }}" width="{{ $width }}" height="{{ $height }}"
                loading="lazy" decoding="async" style="width: 100%; height: auto; aspect-ratio: {{ $width }} / {{ $height }}; object-fit: contain">
            @if ($ad->link) </a> @endif
        @endif
    </div>
@elseif (app()->environment('local'))
    <div {{ $attributes->class('adbox') }} style="width: {{ $width }}px; max-width: 100%; height: {{ $height }}px">
        {{ __('site.ad', ['size' => \App\Support\BanglaDate::digits($width).' × '.\App\Support\BanglaDate::digits($height)]) }}
    </div>
@endif
