{{-- "Latest" and "Most read" beside the lead: tabs when there are two. --}}
@props(['blocks'])
<div {{ $attributes }} @if (count($blocks) > 1) x-data="{ tab: 0 }" @endif>
    @if (count($blocks) > 1)
        <div class="flex gap-5 border-b-2 border-neutral-200 font-semibold dark:border-neutral-800" role="tablist">
            @foreach ($blocks as $block)
                <button type="button" role="tab" id="rail-tab-{{ $loop->index }}" x-on:click="tab = {{ $loop->index }}" x-bind:aria-selected="tab === {{ $loop->index }}"
                    class="-mb-0.5 border-b-2 border-transparent pb-2 text-neutral-500 aria-selected:border-brand-ink aria-selected:text-ink dark:aria-selected:text-neutral-100">
                    {{ $block['section']->heading() }}
                </button>
            @endforeach
        </div>
    @else
        <x-site.side-title>{{ $blocks[0]['section']->heading() }}</x-site.side-title>
    @endif

    @foreach ($blocks as $block)
        <ol class="divide-y divide-neutral-200 dark:divide-neutral-800"
            @if (count($blocks) > 1) role="tabpanel" aria-labelledby="rail-tab-{{ $loop->index }}" x-show="tab === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif @endif>
            @foreach ($block['news'] as $item)
                <li class="group relative flex gap-4 py-3">
                    <span class="w-6 shrink-0 font-serif text-2xl font-bold text-neutral-300 dark:text-neutral-600" aria-hidden="true">{{ \App\Support\BanglaDate::digits($loop->iteration) }}</span>
                    <div>
                        <h3 class="headline leading-6"><a href="{{ $item->url() }}" class="after:absolute after:inset-0">{{ $item->title }}</a></h3>
                        <x-news.meta :news="$item" class="mt-0.5 text-xs!" />
                    </div>
                </li>
            @endforeach
        </ol>
    @endforeach
</div>
