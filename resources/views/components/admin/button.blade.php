@props(['variant' => 'primary', 'href' => null, 'type' => 'submit'])
@php
    $classes = [
        'inline-flex min-h-10 items-center justify-center gap-2 rounded-md px-3.5 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors lg:min-h-9',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand disabled:opacity-50',
        match ($variant) {
            'secondary' => 'border border-neutral-300 bg-white text-neutral-800 hover:border-neutral-900',
            'danger' => 'bg-red-600 text-white hover:bg-red-700',
            'ghost' => 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-950',
            default => 'bg-brand text-white hover:bg-brand-strong',
        },
    ];
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
