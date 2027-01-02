{{-- docs/design/html/category.html --}}
@php
    $items = $news->getCollection();
    $hasLead = $news->currentPage() === 1 && $items->count() >= 3;
    $first = $items->first();
    $crumbs = $category->is($top) ? [$category->name => null] : [$top->name => route('category', $top->slug), $category->name => null];
@endphp
<x-layouts.site :title="$category->name" :description="$category->description" :current="$top->id"
    :schema="[\App\Support\Seo\Schema::breadcrumbs(array_filter([$top->name => route('category', $top->slug), $category->name => route('category', $category->slug)]))]">
    <div class="wrap">
        <div class="chead">
            <x-site.breadcrumbs :items="$crumbs" />
            <h1>{{ $category->name }}</h1>
            @if ($category->description)
                <div class="desc">{{ $category->description }}</div>
            @endif
            <div class="chips">
                @if ($children->isNotEmpty())
                    <a href="{{ route('category', $top->slug) }}" @class(['on' => $category->is($top)])>{{ __('site.all') }}</a>
                    @foreach ($children as $child)
                        <a href="{{ route('category', $child->slug) }}" @class(['on' => $category->is($child)])>{{ $child->name }}</a>
                    @endforeach
                @endif
            </div>
        </div>

        @if ($hasLead)
            <section class="top">
                <article class="main linked">
                    <x-image :media="$first->thumbnail" :alt="$first->title" :width="1200" :seed="$first->id" priority />
                    @if ($first->shoulder)
                        <div class="shoulder">{{ $first->shoulder }}</div>
                    @endif
                    <h2><a href="{{ $first->url() }}" class="stretch">{{ $first->title }}</a></h2>
                    <p>{{ $first->excerpt }}</p>
                </article>
                <div class="side2">
                    @foreach ($items->slice(1, 2) as $item)
                        <article class="linked">
                            <x-image :media="$item->thumbnail" :alt="$item->title" :width="400" :seed="$item->id" />
                            <h2><a href="{{ $item->url() }}" class="stretch">{{ $item->title }}</a></h2>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- The lead stories are not repeated in the list below. --}}
        <x-news.listing :news="$hasLead ? (clone $news)->setCollection($items->slice(3)) : $news" :title="__('site.latest')">
            <x-news.ranked :items="$mostRead" :title="__('site.in_this_category')" />
            <x-ad position="category_side" class="my-[30px]" />
            <x-news.reporters :reporters="$reporters" :title="__('site.category_reporters')" :designation="false" />
        </x-news.listing>
    </div>
</x-layouts.site>
