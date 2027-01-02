@props(['variant' => 'primary', 'href' => null, 'type' => 'submit', 'size' => null])
@php
    $classes = ['btn', 'btn-'.(in_array($variant, ['secondary', 'danger', 'ghost'], true) ? $variant : 'primary'), 'btn-sm' => $size === 'sm'];
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
