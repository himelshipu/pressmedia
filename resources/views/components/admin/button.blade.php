@props(['variant' => 'primary', 'href' => null, 'type' => 'submit'])
@php
    $classes = [
        'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand disabled:opacity-50',
        match ($variant) {
            'secondary' => 'border border-neutral-300 bg-white text-neutral-800 hover:bg-neutral-50',
            'danger' => 'bg-red-600 text-white hover:bg-red-700',
            'ghost' => 'text-neutral-700 hover:bg-neutral-100',
            default => 'bg-brand text-white hover:bg-brand-strong',
        },
    ];
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
