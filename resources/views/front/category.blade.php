@php
    $items = $news->getCollection();
    $hasLead = $news->currentPage() === 1 && $items->count() >= 3;
    $crumbs = $category->is($top) ? [$category->name => null] : [$top->name => route('category', $top->slug), $category->name => null];
    $chip = 'shrink-0 rounded-full border px-4 py-1.5 text-sm font-semibold';
    $on = 'border-ink bg-ink text-white dark:border-neutral-100 dark:bg-neutral-100 dark:text-neutral-900';
    $off = 'border-neutral-300 hover:border-brand-ink dark:border-neutral-700';
@endphp
<x-layouts.site :title="$category->name" :current="$top->id">
    <div class="shell py-6">
        <x-site.breadcrumbs :items="$crumbs" />
        <h1 class="mt-1 font-serif text-4xl font-bold">{{ $category->name }}</h1>

        @if ($children->isNotEmpty())
            <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
                <a href="{{ route('category', $top->slug) }}" @class([$chip, $category->is($top) ? $on : $off])>{{ __('site.all') }}</a>
                @foreach ($children as $child)
                    <a href="{{ route('category', $child->slug) }}" @class([$chip, $category->is($child) ? $on : $off])>{{ $child->name }}</a>
                @endforeach
            </div>
        @endif

        <div class="mt-5 border-t border-neutral-200 pt-6 dark:border-neutral-800">
            @if ($hasLead)
                <div class="mb-10 grid gap-6 lg:grid-cols-5">
                    <x-news.card :news="$items->first()" lead excerpt priority :level="2" class="lg:col-span-3" />
                    <div class="grid content-start gap-6 sm:grid-cols-2 lg:col-span-2 lg:grid-cols-1">
                        @foreach ($items->slice(1, 2) as $item)
                            <x-news.card :news="$item" :level="2" />
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- The lead stories are not repeated in the list below. --}}
            <x-news.listing :news="$hasLead ? (clone $news)->setCollection($items->slice(3)) : $news" :latest="$latest" :title="__('site.latest')" />
        </div>
    </div>
</x-layouts.site>
