{{-- A titled part of a page, set off by rules rather than a box. --}}
@props(['title' => null, 'flush' => false])
<section {{ $attributes }}>
    @if ($title)
        <header class="flex flex-wrap items-center justify-between gap-2 border-b-2 border-neutral-900 pb-1.5">
            <h2 class="text-sm font-semibold">{{ $title }}</h2>
            @isset($actions) <div class="flex gap-2">{{ $actions }}</div> @endisset
        </header>
    @endif
    <div @class(['pt-4' => ! $flush && $title, 'border-b border-neutral-200' => $flush, 'border-t border-neutral-200' => $flush && ! $title])>{{ $slot }}</div>
</section>
