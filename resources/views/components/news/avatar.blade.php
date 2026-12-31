@props(['reporter', 'size' => 48])
@if ($reporter->photo)
    <img src="{{ $reporter->photoUrl() }}" alt="{{ $reporter->name }}" width="{{ $size }}" height="{{ $size }}" loading="lazy" {{ $attributes->class('shrink-0 rounded-full object-cover') }}>
@else
    <span aria-hidden="true" {{ $attributes->class('flex shrink-0 items-center justify-center rounded-full bg-brand-soft font-serif text-lg font-bold text-brand dark:bg-neutral-800 dark:text-neutral-200') }} style="width: {{ $size }}px; height: {{ $size }}px">{{ mb_substr($reporter->name, 0, 1) }}</span>
@endif
