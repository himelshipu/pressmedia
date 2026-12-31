<x-layouts.site :title="$tag->name">
    <div class="shell py-6">
        <x-site.breadcrumbs :items="['#'.$tag->name => null]" />
        <h1 class="mt-1 mb-6 font-serif text-4xl font-bold">#{{ $tag->name }}</h1>
        <x-news.listing :news="$news" :latest="$latest" />
    </div>
</x-layouts.site>
