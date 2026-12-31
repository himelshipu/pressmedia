@php
    $category = $news->category;
    $crumbs = [];
    if ($category->parent) {
        $crumbs[$category->parent->name] = route('category', $category->parent->slug);
    }
    $crumbs[$category->name] = route('category', $category->slug);
    $reporter = $news->reporter;
    $updated = $news->updated_at && $news->updated_at->diffInMinutes($news->published_at, true) >= 5 && $news->updated_at->gt($news->published_at);
@endphp
<x-layouts.site :title="$news->meta_title ?: $news->title" :description="$news->meta_description ?: $news->excerpt" :current="$category->parent_id ?? $category->id">
    <div class="shell py-5 max-lg:pb-20">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <article class="min-w-0">
                <x-site.breadcrumbs :items="$crumbs" />

                @if ($news->is_live)
                    <p class="mt-4 text-sm font-semibold text-red-700 dark:text-red-400">● {{ __('site.live') }}</p>
                @endif
                @if ($news->shoulder)
                    <p class="mt-3 font-semibold text-brand-ink">{{ $news->shoulder }}</p>
                @endif
                <h1 class="mt-2 font-serif text-3xl leading-snug font-bold text-balance sm:text-4xl sm:leading-snug">{{ $news->title }}</h1>
                @if ($news->sub_title)
                    <p class="mt-3 text-lg leading-8 text-neutral-600 dark:text-neutral-400">{{ $news->sub_title }}</p>
                @endif

                <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-y border-neutral-200 py-3 dark:border-neutral-800">
                    <div class="flex items-center gap-3">
                        @if ($reporter)
                            <x-news.avatar :reporter="$reporter" :size="44" />
                        @endif
                        <div class="text-sm text-neutral-500 dark:text-neutral-400">
                            @if ($reporter)
                                <a href="{{ route('reporter', [$reporter->id, $reporter->slug]) }}" class="text-base font-semibold text-brand-ink hover:underline">{{ $reporter->name }}</a>
                            @elseif ($news->byline_text)
                                <p class="text-base font-semibold text-ink dark:text-neutral-100">{{ $news->byline_text }}</p>
                            @endif
                            <p>
                                {{ __('site.published') }}: <time datetime="{{ $news->published_at->toIso8601String() }}">{{ \App\Support\BanglaDate::dateTime($news->published_at) }}</time>
                                @if ($updated)
                                    <span aria-hidden="true">·</span> {{ __('site.updated') }}: <time datetime="{{ $news->updated_at->toIso8601String() }}">{{ \App\Support\BanglaDate::dateTime($news->updated_at) }}</time>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 max-lg:hidden">
                        <x-site.tools class="text-sm" />
                        <x-news.share :url="$news->url()" :title="$news->title" />
                    </div>
                </div>

                @if ($news->thumbnail)
                    <figure class="mt-5">
                        <x-news.image :media="$news->thumbnail" :alt="$news->thumbnail_caption ?: $news->title" :width="1200" priority />
                        @if ($news->thumbnail_caption)
                            <figcaption class="mt-2 border-l-4 border-brand-ink pl-3 text-sm text-neutral-500">{{ $news->thumbnail_caption }}</figcaption>
                        @endif
                    </figure>
                @endif

                {{-- Sanitised when it was saved (BodySanitizer). --}}
                <div class="article-body mt-6 max-w-[700px]">{!! $news->body?->body !!}</div>

                @if ($news->tags->isNotEmpty())
                    <ul class="mt-8 flex flex-wrap gap-2" aria-label="{{ __('site.tags') }}">
                        @foreach ($news->tags as $tag)
                            <li><a href="{{ route('tag', $tag->slug) }}" class="block rounded-full border border-neutral-200 bg-neutral-50 px-4 py-1 text-sm hover:border-brand-ink dark:border-neutral-700 dark:bg-neutral-900">#{{ $tag->name }}</a></li>
                        @endforeach
                    </ul>
                @endif

                @if (feature('events') && $news->event?->is_active)
                    <a href="{{ route('event', $news->event->slug) }}" class="mt-6 block rounded-lg bg-brand-soft p-4 dark:bg-neutral-900">
                        <span class="block text-sm font-semibold text-brand-ink">{{ __('site.special_event') }}</span>
                        <span class="font-serif text-lg font-bold">{{ $news->event->name }}: {{ __('site.all_in_one') }} →</span>
                    </a>
                @endif

                @if ($reporter)
                    <div class="mt-6 flex flex-wrap items-center gap-4 rounded-lg border border-neutral-200 p-4 dark:border-neutral-800">
                        <x-news.avatar :reporter="$reporter" :size="64" />
                        <div class="min-w-0 flex-1">
                            <p class="font-serif text-lg font-bold">{{ $reporter->name }}</p>
                            <p class="text-sm text-neutral-500">{{ $reporter->designation }}</p>
                        </div>
                        <a href="{{ route('reporter', [$reporter->id, $reporter->slug]) }}" class="rounded-md border border-neutral-300 px-4 py-2 text-sm font-semibold hover:border-brand-ink dark:border-neutral-700">{{ __('site.view_profile') }} →</a>
                    </div>
                @endif
            </article>

            <aside class="space-y-8">
                <x-news.ranked :items="$latest" :title="__('site.latest')" />
                @if ($sameCategory->isNotEmpty())
                    <section>
                        <x-site.side-title>{{ __('site.more_in', ['name' => $category->name]) }}</x-site.side-title>
                        @foreach ($sameCategory as $item)
                            <x-news.list-item :news="$item" class="border-b border-neutral-200 py-3 dark:border-neutral-800" />
                        @endforeach
                    </section>
                @endif
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-12">
                <x-site.section-title>{{ __('site.related') }}</x-site.section-title>
                <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-news.card :news="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Within thumb's reach on phones. --}}
    <div x-data="share(@js($news->url()), @js($news->title))" class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-neutral-200 bg-white text-xs font-semibold lg:hidden dark:border-neutral-800 dark:bg-neutral-950">
        <button type="button" x-on:click="send()" class="py-3">↗ {{ __('site.share') }}</button>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($news->url()) }}" target="_blank" rel="noopener" class="py-3 text-center">f {{ __('site.facebook') }}</a>
        <button type="button" x-on:click="copy()" class="py-3"><span x-show="! copied">⧉ {{ __('site.copy_link') }}</span><span x-cloak x-show="copied">✓ {{ __('site.copied') }}</span></button>
        <button type="button" x-on:click="$store.reader.scale >= 1.4 ? $store.reader.resize(-1) : $store.reader.resize(1)" class="py-3">অ+ {{ __('site.text_size') }}</button>
    </div>
</x-layouts.site>
