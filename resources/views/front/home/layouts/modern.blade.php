<div class="grid gap-8 lg:grid-cols-12">
    <div @class(['min-w-0', 'lg:col-span-8' => $rail, 'lg:col-span-12' => ! $rail])>
        <x-news.card :news="$news->first()" lead excerpt priority :level="2" />
        <div class="mt-6 grid gap-5 border-t border-neutral-200 pt-6 sm:grid-cols-2 dark:border-neutral-800">
            @foreach ($news->slice(1) as $item)
                <x-news.list-item :news="$item" />
            @endforeach
        </div>
    </div>

    @if ($rail)
        <x-home.rail :blocks="$rail" class="rounded-xl bg-neutral-50 p-5 lg:col-span-4 lg:self-start dark:bg-neutral-900" />
    @endif
</div>
