{{-- "Latest" and "Most read" beside the lead: tabs when there are two. --}}
@props(['blocks'])
<div {{ $attributes }} x-data="{ tab: 0 }">
    <div class="tabs" role="tablist">
        @foreach ($blocks as $block)
            <button type="button" role="tab" id="rail-tab-{{ $loop->index }}" x-on:click="tab = {{ $loop->index }}"
                x-bind:aria-selected="tab === {{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                {{ $block['section']->heading() }}
            </button>
        @endforeach
    </div>

    @foreach ($blocks as $block)
        <div role="tabpanel" aria-labelledby="rail-tab-{{ $loop->index }}" x-show="tab === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif>
            <x-news.numbers :items="$block['news']" time />
        </div>
    @endforeach
</div>
