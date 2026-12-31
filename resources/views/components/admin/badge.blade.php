@props(['color' => 'gray'])
<span {{ $attributes->class([
    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap',
    match ($color) {
        'green' => 'bg-emerald-100 text-emerald-800',
        'amber' => 'bg-amber-100 text-amber-900',
        'red' => 'bg-red-100 text-red-800',
        'blue' => 'bg-sky-100 text-sky-900',
        default => 'bg-neutral-100 text-neutral-700',
    },
]) }}>{{ $slot }}</span>
