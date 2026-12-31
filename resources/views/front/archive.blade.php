@php $label = \App\Support\BanglaDate::full($day); @endphp
<x-layouts.site :title="__('site.archive').' – '.\App\Support\BanglaDate::date($day)">
    <div class="shell py-6">
        <x-site.breadcrumbs :items="[__('site.archive') => null]" />
        <h1 class="mt-1 font-serif text-3xl font-bold">{{ $label }}</h1>

        <div class="mt-4 mb-6 flex flex-wrap items-center gap-3">
            <a href="{{ route('archive.date', $day->subDay()->format('Y-m-d')) }}" class="rounded-md border border-neutral-300 px-4 py-2 text-sm font-semibold dark:border-neutral-700">← {{ __('site.previous_day') }}</a>
            <form method="GET" action="{{ route('archive') }}" class="flex items-center gap-2">
                <label for="date" class="sr-only">{{ __('site.pick_date') }}</label>
                <input type="date" id="date" name="date" value="{{ $day->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}"
                    class="rounded-md border border-neutral-300 bg-white px-3 py-1.5 dark:border-neutral-700 dark:bg-neutral-900">
                <button class="rounded-md bg-brand px-4 py-2 text-sm font-semibold text-white">{{ __('site.show') }}</button>
            </form>
            @unless ($day->isToday())
                <a href="{{ route('archive.date', $day->addDay()->format('Y-m-d')) }}" class="rounded-md border border-neutral-300 px-4 py-2 text-sm font-semibold dark:border-neutral-700">{{ __('site.next_day') }} →</a>
            @endunless
        </div>

        <x-news.listing :news="$news" :latest="$latest" />
    </div>
</x-layouts.site>
