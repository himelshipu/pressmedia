{{-- The stories of a section in one of its styles. --}}
@props(['news', 'style' => 'grid'])
@if ($style === 'big-left')
    <div class="grid gap-6 lg:grid-cols-2">
        <x-news.card :news="$news->first()" lead excerpt />
        <div class="divide-y divide-neutral-200 dark:divide-neutral-800">
            @foreach ($news->slice(1) as $item)
                <x-news.list-item :news="$item" class="py-3 first:pt-0" />
            @endforeach
        </div>
    </div>
@elseif ($style === 'list')
    <x-news.card :news="$news->first()" />
    <ul class="mt-3 divide-y divide-neutral-200 dark:divide-neutral-800">
        @foreach ($news->slice(1) as $item)
            <li class="group relative py-2.5">
                <h3 class="headline leading-7"><a href="{{ $item->url() }}" class="after:absolute after:inset-0">{{ $item->title }}</a></h3>
            </li>
        @endforeach
    </ul>
@else
    {{-- Phones show the first as a card and the rest compactly. --}}
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($news as $item)
            <x-news.card :news="$item" @class(['max-sm:hidden' => ! $loop->first]) />
            @unless ($loop->first)
                <x-news.list-item :news="$item" class="sm:hidden" />
            @endunless
        @endforeach
    </div>
@endif
