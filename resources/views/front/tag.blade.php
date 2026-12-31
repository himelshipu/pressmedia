<x-layouts.site :title="$tag->name">
    <div class="wrap">
        <div class="chead">
            <x-site.breadcrumbs :items="['#'.$tag->name => null]" />
            <h1>#{{ $tag->name }}</h1>
        </div>
        <x-news.listing :news="$news">
            <x-news.ranked :items="$latest" :title="__('site.latest')" />
        </x-news.listing>
    </div>
</x-layouts.site>
