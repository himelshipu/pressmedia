<x-layouts.site>
    <div class="shell py-6">
        <h1 class="sr-only">{{ site_name() }}</h1>
        <div class="grid gap-8 lg:grid-cols-[2fr_1fr]">
            <x-news.card :news="$news->first()" lead excerpt priority :level="2" />
            <div class="space-y-6">
                @foreach ($news->slice(1, 3) as $item)
                    <x-news.list-item :news="$item" />
                @endforeach
            </div>
        </div>

        @if ($news->count() > 4)
            <section class="mt-10">
                <x-site.section-title>{{ __('site.latest') }}</x-site.section-title>
                <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($news->slice(4) as $item)
                        <x-news.card :news="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.site>
