@props(['type' => 'success'])
<div role="{{ $type === 'error' ? 'alert' : 'status' }}" {{ $attributes->class([
    'rounded-lg border px-4 py-3 text-sm',
    match ($type) {
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
    },
]) }}>{{ $slot }}</div>
