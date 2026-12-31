{{-- A titled numbered list for sidebars. --}}
@props(['items', 'title', 'time' => false])
@if ($items->isNotEmpty())
    <section {{ $attributes }}>
        <div class="tabs"><h2 class="on">{{ $title }}</h2></div>
        <x-news.numbers :items="$items" :time="$time" />
    </section>
@endif
