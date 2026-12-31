<div class="grid gap-6 lg:grid-cols-3">
    <x-news.card :news="$news->first()" lead excerpt priority :level="2" class="lg:col-span-2" />
    <div class="grid content-start gap-6 sm:grid-cols-2 lg:grid-cols-1">
        @foreach ($news->slice(1, 2) as $item)
            <x-news.card :news="$item" />
        @endforeach
    </div>
</div>

@if ($news->count() > 3)
    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($news->slice(3) as $item)
            <x-news.card :news="$item" />
        @endforeach
    </div>
@endif

@if ($rail)
    <div class="mt-10 grid gap-10 md:grid-cols-2">
        @foreach ($rail as $block)
            <x-news.ranked :items="$block['news']" :title="$block['section']->heading()" />
        @endforeach
    </div>
@endif
