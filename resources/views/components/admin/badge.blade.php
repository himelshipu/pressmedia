{{-- A state, shown as a coloured dot and a word. --}}
@props(['color' => 'gray'])
<span {{ $attributes->class([
    'inline-flex items-center gap-1.5 text-xs font-semibold whitespace-nowrap before:size-1.5 before:rounded-full before:bg-current',
    match ($color) {
        'green' => 'text-emerald-700',
        'amber' => 'text-amber-700',
        'red' => 'text-red-700',
        'blue' => 'text-sky-700',
        default => 'text-neutral-500',
    },
]) }}>{{ $slot }}</span>
