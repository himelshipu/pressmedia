{{-- A paged list of stories with the latest headlines beside it. --}}
@props(['news', 'latest', 'title' => null])
<div {{ $attributes->class('grid gap-10 lg:grid-cols-[minmax(0,1fr)_20rem]') }}>
    <section>
        @if ($title)
            <x-site.section-title class="mb-2">{{ $title }}</x-site.section-title>
        @endif
        @forelse ($news as $item)
            <x-news.list-item :news="$item" wide :level="2" class="border-b border-neutral-200 py-5 dark:border-neutral-800" />
        @empty
            <p class="py-10 text-center text-neutral-500">{{ __('site.no_news') }}</p>
        @endforelse
        <x-site.pager :paginator="$news" />
    </section>
    <aside class="space-y-8">
        <x-news.ranked :items="$latest" :title="__('site.latest')" />
        {{ $slot }}
    </aside>
</div>
