@props(['level' => 2])
<h{{ $level }} {{ $attributes->class('border-t-2 border-ink pt-2 font-serif text-2xl font-bold dark:border-neutral-600') }}>{{ $slot }}</h{{ $level }}>
