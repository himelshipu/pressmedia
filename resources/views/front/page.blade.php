<x-layouts.site :title="$page->title">
    <article class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <x-site.breadcrumbs :items="[$page->title => null]" />
        <h1 class="mt-2 font-serif text-4xl font-bold">{{ $page->title }}</h1>
        {{-- Sanitised when it was saved (BodySanitizer). --}}
        <div class="article-body mt-6">{!! $page->body !!}</div>
    </article>
</x-layouts.site>
