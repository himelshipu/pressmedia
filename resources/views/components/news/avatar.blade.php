{{-- The CSS around it may size it; "size" is the fallback. --}}
@props(['reporter', 'size' => 52])
@if ($reporter->photo)
    <img src="{{ $reporter->photoUrl() }}" alt="{{ $reporter->name }}" width="{{ $size }}" height="{{ $size }}" loading="lazy" {{ $attributes->class('avatar') }}>
@else
    <span aria-hidden="true" {{ $attributes->class(['avatar ph', 'g'.($reporter->id % 8 + 1)]) }}></span>
@endif
