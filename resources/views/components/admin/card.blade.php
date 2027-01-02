{{-- A white card. "flush" lets rows and tables run to its edges. --}}
@props(['title' => null, 'flush' => false])
<section {{ $attributes->class(['card', 'card-pad' => ! $flush]) }}>
    @if ($title)
        <header @class(['flex flex-wrap items-center justify-between gap-2', 'px-[18px] pt-[18px] pb-3 sm:px-[22px]' => $flush, 'mb-3.5' => ! $flush])>
            <h2 class="card-title">{{ $title }}</h2>
            @isset($actions) <div class="flex gap-2">{{ $actions }}</div> @endisset
        </header>
    @endif
    {{ $slot }}
</section>
