@props(['title' => null, 'flush' => false])
<section {{ $attributes->class('rounded-xl border border-neutral-200 bg-white shadow-xs') }}>
    @if ($title)
        <header class="flex flex-wrap items-center justify-between gap-2 border-b border-neutral-100 px-5 py-3.5">
            <h2 class="font-semibold">{{ $title }}</h2>
            @isset($actions) <div class="flex gap-2">{{ $actions }}</div> @endisset
        </header>
    @endif
    <div @class(['p-5' => ! $flush])>{{ $slot }}</div>
</section>
