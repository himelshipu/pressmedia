@props(['src' => null, 'name'])
@if ($src)
    <img src="{{ $src }}" alt="" width="40" height="40" loading="lazy" {{ $attributes->class('size-10 shrink-0 rounded-full object-cover') }}>
@else
    <span {{ $attributes->class('flex size-10 shrink-0 items-center justify-center rounded-full bg-neutral-200 font-semibold text-neutral-600') }} aria-hidden="true">{{ mb_substr($name, 0, 1) }}</span>
@endif
