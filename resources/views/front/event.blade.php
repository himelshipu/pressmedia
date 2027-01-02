<x-layouts.site :title="$event->name" :description="$event->description" :image="$event->banner?->socialUrl()">
    <header class="event" @if ($event->color) style="background: {{ $event->color }}" @endif>
        <div class="shell grid items-center gap-6 py-8 md:grid-cols-[minmax(0,1fr)_24rem]">
            <div>
                <p class="chip inline-block">{{ __('site.special_event') }}</p>
                <h1 class="mt-3 text-[40px]! text-white!">{{ $event->name }}</h1>
                @if ($event->description)
                    <p class="mt-3 max-w-2xl leading-8 text-white/90">{{ $event->description }}</p>
                @endif
            </div>
            @if ($event->banner)
                <x-image :media="$event->banner" :alt="$event->name" priority />
            @endif
        </div>
    </header>

    <div class="wrap">
        @if ($live->isNotEmpty())
            <section class="mt">
                <x-site.section-header :title="__('site.live')" />
                <div class="row4 rows-sm">
                    @foreach ($live as $item)
                        <x-news.card :news="$item" time />
                    @endforeach
                </div>
            </section>
        @endif

        <x-news.listing :news="$news" :title="__('site.all_news')">
            <x-news.ranked :items="$latest" :title="__('site.latest')" />
        </x-news.listing>
    </div>
</x-layouts.site>
