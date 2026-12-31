<x-layouts.site :title="$page->title">
    <article class="wrap">
        <div class="chead mx-auto max-w-[720px]">
            <x-site.breadcrumbs :items="[$page->title => null]" />
            <h1>{{ $page->title }}</h1>
        </div>
        {{-- Sanitised when it was saved (BodySanitizer). --}}
        <div class="article-body mx-auto mt-6">{!! $page->body !!}</div>
    </article>
</x-layouts.site>
