{{-- Numbered headlines for sidebars. --}}
@props(['items', 'title'])
@if ($items->isNotEmpty())
    <section {{ $attributes }}>
        <x-site.side-title>{{ $title }}</x-site.side-title>
        <ol class="divide-y divide-neutral-200 dark:divide-neutral-800">
            @foreach ($items as $item)
                <li class="group relative flex gap-4 py-3">
                    <span class="w-6 shrink-0 font-serif text-2xl font-bold text-neutral-300 dark:text-neutral-600" aria-hidden="true">{{ \App\Support\BanglaDate::digits($loop->iteration) }}</span>
                    <h3 class="headline leading-6"><a href="{{ $item->url() }}" class="after:absolute after:inset-0">{{ $item->title }}</a></h3>
                </li>
            @endforeach
        </ol>
    </section>
@endif
