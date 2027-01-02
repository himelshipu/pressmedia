@props(['label', 'value', 'href' => null, 'tone' => 'muted'])
{{-- One number of the dashboard; the slot says how it compares. --}}
<{{ $href ? 'a' : 'div' }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['card block px-4 py-3.5 md:px-5 md:py-[18px]', 'hover:border-brand' => $href]) }}>
    <span class="block font-medium text-neutral-500">{{ $label }}</span>
    <span class="mt-1.5 block text-2xl leading-tight font-bold tabular-nums md:text-[30px]">{{ number_format($value) }}</span>
    <span @class([
        'mt-1 block text-[13px]',
        'font-medium text-emerald-700' => $tone === 'up',
        'font-medium text-amber-700' => $tone === 'warn',
        'text-neutral-500' => $tone === 'muted',
    ])>{{ $slot }}</span>
</{{ $href ? 'a' : 'div' }}>
