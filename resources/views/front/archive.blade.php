<x-layouts.site :title="__('site.archive').' – '.\App\Support\BanglaDate::date($day)">
    <div class="wrap">
        <div class="chead">
            <x-site.breadcrumbs :items="[__('site.archive') => null]" />
            <h1>{{ \App\Support\BanglaDate::full($day) }}</h1>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <a href="{{ route('archive.date', $day->subDay()->format('Y-m-d')) }}" class="btn ghost">← {{ __('site.previous_day') }}</a>
                <form method="GET" action="{{ route('archive') }}" class="flex items-center gap-2">
                    <label for="date" class="sr-only">{{ __('site.pick_date') }}</label>
                    <input type="date" id="date" name="date" value="{{ $day->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}"
                        class="rounded-md border border-[var(--line)] bg-[var(--bg)] px-3 py-2">
                    <button class="btn">{{ __('site.show') }}</button>
                </form>
                @unless ($day->isToday())
                    <a href="{{ route('archive.date', $day->addDay()->format('Y-m-d')) }}" class="btn ghost">{{ __('site.next_day') }} →</a>
                @endunless
            </div>
        </div>

        <x-news.listing :news="$news">
            <x-news.ranked :items="$latest" :title="__('site.latest')" />
        </x-news.listing>
    </div>
</x-layouts.site>
