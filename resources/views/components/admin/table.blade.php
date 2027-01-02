{{--
    A data table: optional toolbar, column headings, rows, and the pages below.
    "items" is the paginator or collection that the rows come from.
--}}
@props(['items' => null, 'emptyTitle' => '', 'emptyIcon' => 'inbox'])
<div {{ $attributes->class('flex flex-col gap-3') }}>
    @isset($toolbar)
        <div class="flex flex-wrap items-center gap-2.5">{{ $toolbar }}</div>
    @endisset

    <div class="card overflow-hidden">
        @if ($items !== null && $items->isEmpty())
            <x-admin.empty-state :icon="$emptyIcon" :title="$emptyTitle" />
        @else
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead><tr>{{ $head }}</tr></thead>
                    <tbody>{{ $slot }}</tbody>
                </table>
            </div>
        @endif
    </div>

    @if ($items instanceof \Illuminate\Contracts\Pagination\Paginator && $items->isNotEmpty())
        <div class="flex items-center justify-between gap-3 text-neutral-500">
            <span>{{ __('common.showing', ['from' => $items->firstItem(), 'to' => $items->lastItem()]) }}</span>
            <div @class(['flex gap-2', 'hidden' => ! $items->previousPageUrl() && ! $items->nextPageUrl()])>
                @foreach (['previous' => $items->previousPageUrl(), 'next' => $items->nextPageUrl()] as $key => $url)
                    @if ($url)
                        <a href="{{ $url }}" class="btn btn-secondary btn-sm">{{ __('common.'.$key) }}</a>
                    @else
                        <span class="btn btn-secondary btn-sm opacity-50" aria-disabled="true">{{ __('common.'.$key) }}</span>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
</div>
