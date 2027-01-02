{{-- A paged list of stories with a sidebar beside it. --}}
@props(['news', 'title' => null, 'empty' => null])
<div {{ $attributes->class('body2') }}>
    <section>
        @if ($title)
            <x-site.section-header :title="$title" />
        @endif
        @forelse ($news as $item)
            <x-news.item :news="$item" />
        @empty
            <p class="muted py-10 text-center">{{ $empty ?? __('site.no_news') }}</p>
        @endforelse
        <x-site.pager :paginator="$news" />
    </section>
    <aside class="side">
        {{ $slot }}
    </aside>
</div>
