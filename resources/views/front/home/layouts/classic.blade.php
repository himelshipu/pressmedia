<div class="grid gap-6 lg:grid-cols-12">
    <x-news.card :news="$news->first()" lead excerpt priority :level="2" @class(['lg:col-span-5' => $rail, 'lg:col-span-7' => ! $rail]) />

    <div @class(['space-y-5 lg:border-x lg:border-neutral-200 lg:px-6 dark:lg:border-neutral-800', 'lg:col-span-4' => $rail, 'lg:col-span-5 lg:border-r-0 lg:pr-0' => ! $rail])>
        @foreach ($news->slice(1, 2) as $item)
            <x-news.card :news="$item" class="max-lg:hidden" />
            <x-news.list-item :news="$item" class="lg:hidden" />
        @endforeach
        @foreach ($news->slice(3) as $item)
            <x-news.list-item :news="$item" />
        @endforeach
    </div>

    @if ($rail)
        <x-home.rail :blocks="$rail" class="lg:col-span-3" />
    @endif
</div>
