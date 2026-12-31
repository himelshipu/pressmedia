<x-layouts.site :title="$event->name" :description="$event->description">
    <header class="bg-brand text-white" @if ($event->color) style="background-color: {{ $event->color }}" @endif>
        <div class="shell grid items-center gap-6 py-8 md:grid-cols-[minmax(0,1fr)_24rem]">
            <div>
                <p class="inline-block rounded-full bg-white/20 px-3 py-0.5 text-sm font-semibold">{{ __('site.special_event') }}</p>
                <h1 class="mt-3 font-serif text-4xl font-bold">{{ $event->name }}</h1>
                @if ($event->description)
                    <p class="mt-3 max-w-2xl leading-8 text-white/90">{{ $event->description }}</p>
                @endif
            </div>
            @if ($event->banner)
                <x-news.image :media="$event->banner" :alt="$event->name" priority />
            @endif
        </div>
    </header>

    <div class="shell py-8">
        @if ($live->isNotEmpty())
            <section class="mb-10">
                <x-site.section-title class="mb-4"><span class="text-red-700 dark:text-red-400">●</span> {{ __('site.live') }}</x-site.section-title>
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($live as $item)
                        <x-news.list-item :news="$item" />
                    @endforeach
                </div>
            </section>
        @endif

        <x-news.listing :news="$news" :latest="$latest" :title="__('site.all_news')" />
    </div>
</x-layouts.site>
