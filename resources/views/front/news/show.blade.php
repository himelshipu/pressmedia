{{-- docs/design/html/detail.html --}}
@php
    $category = $news->category;
    $crumbs = [];
    if ($category->parent) {
        $crumbs[$category->parent->name] = route('category', $category->parent->slug);
    }
    $crumbs[$category->name] = route('category', $category->slug);
    $reporter = $news->reporter;
    $schema = [\App\Support\Seo\Schema::article($news, $updates), \App\Support\Seo\Schema::breadcrumbs($crumbs)];
    $preview ??= false;
    $updated = $news->updated_at && $news->updated_at->diffInMinutes($news->published_at, true) >= 5 && $news->updated_at->gt($news->published_at);
@endphp
<x-layouts.site :title="$news->meta_title ?: $news->title" :description="$news->meta_description ?: $news->excerpt" :current="$category->parent_id ?? $category->id" class="has-sharebar"
    type="article" :canonical="$news->url()" :noindex="$preview" :image="$news->thumbnail?->socialUrl()" :schema="$schema" :published="$news->published_at->toIso8601String()">
    {{-- A preview is not a reading. --}}
    <div class="wrap" @unless ($preview) data-view="{{ route('news.view', $news->id, false) }}" @endunless>
        <x-site.breadcrumbs :items="$crumbs" :highlight="$topCategory->name" class="art-crumb" />

        <div class="art">
            <article>
                @if ($news->is_live)
                    <span class="live">{{ __('site.live') }}</span>
                @endif
                @if ($news->shoulder)
                    <div class="shoulder">{{ $news->shoulder }}</div>
                @endif
                <h1>{{ $news->title }}</h1>
                @if ($news->sub_title)
                    <p class="sub">{{ $news->sub_title }}</p>
                @endif

                <div class="byline">
                    <div class="by">
                        @if ($reporter)
                            <x-news.avatar :reporter="$reporter" :size="48" />
                        @endif
                        <div>
                            @if ($reporter)
                                <a href="{{ route('reporter', [$reporter->id, $reporter->slug]) }}" class="name">{{ $reporter->name }}</a>
                            @elseif ($news->byline_text)
                                <div class="name">{{ $news->byline_text }}</div>
                            @endif
                            <div class="time">
                                @if ($reporter?->designation) {{ $reporter->designation }} · @endif
                                {{ __('site.published') }}: <time datetime="{{ $news->published_at->toIso8601String() }}">{{ \App\Support\BanglaDate::dateTime($news->published_at) }}</time>
                                @if ($updated)
                                    {{-- The date is not repeated for a change made the same day. --}}
                                    <span class="extra">· {{ __('site.updated') }}: <time datetime="{{ $news->updated_at->toIso8601String() }}">{{ $news->updated_at->isSameDay($news->published_at) ? \App\Support\BanglaDate::time($news->updated_at) : \App\Support\BanglaDate::dateTime($news->updated_at) }}</time></span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <x-news.share :url="$news->url()" :title="$news->title" />
                </div>

                <figure @class(['no-cap' => ! $news->thumbnail_caption])>
                    <x-image :media="$news->thumbnail" :alt="$news->thumbnail_caption ?: $news->title" :width="1200" :seed="$news->id" priority />
                    @if ($news->thumbnail_caption)
                        <figcaption class="cap">{{ $news->thumbnail_caption }}</figcaption>
                    @endif
                </figure>

                {{-- Sanitised when it was saved (BodySanitizer). --}}
                <div class="article-body">{!! $bodyParts[0] !!}</div>
                @if ($bodyParts[1] !== '')
                    <x-ad position="article_inline" class="inad" />
                    <div class="article-body">{!! $bodyParts[1] !!}</div>
                @endif

                @if ($updates)
                    <section class="liveblog" aria-live="polite">
                        <x-site.section-header :title="__('site.live_updates')" />
                        <ol data-live="{{ route('live', $news->id, false) }}">
                            @include('front.news.live-updates')
                        </ol>
                    </section>
                @endif

                @if ($news->tags->isNotEmpty())
                    <ul class="tags" aria-label="{{ __('site.tags') }}">
                        @foreach ($news->tags as $tag)
                            <li><a href="{{ route('tag', $tag->slug) }}">#{{ $tag->name }}</a></li>
                        @endforeach
                    </ul>
                @endif

                @if (feature('events') && $news->event?->is_active)
                    <a href="{{ route('event', $news->event->slug) }}" class="evlink">
                        <x-image :seed="$news->event->id" />
                        <span>
                            <span class="cat block">{{ __('site.special_event') }}</span>
                            <strong>{{ $news->event->name }}: {{ __('site.all_in_one') }} →</strong>
                        </span>
                    </a>
                @endif

                @if ($reporter)
                    <div class="rep">
                        <x-news.avatar :reporter="$reporter" :size="76" />
                        <div class="who">
                            <h2>{{ $reporter->name }}</h2>
                            <div class="muted small">
                                {{ implode(' · ', array_filter([
                                    $reporter->designation,
                                    \Illuminate\Support\Str::limit((string) $reporter->bio, 80),
                                    __('site.report_count', ['count' => \App\Support\BanglaDate::digits($reportCount)]),
                                ])) }}
                            </div>
                        </div>
                        <a href="{{ route('reporter', [$reporter->id, $reporter->slug]) }}" class="btn ghost">{{ __('site.view_profile') }} →</a>
                    </div>
                @endif
            </article>

            <aside class="side">
                <x-news.ranked :items="$mostRead" :title="__('site.most_read')" class="box" />
                <x-ad position="article_side" class="box" />
                @if ($sameCategory->isNotEmpty())
                    <section class="box">
                        <div class="tabs"><h2 class="on">{{ __('site.more_of', ['name' => $topCategory->name]) }}</h2></div>
                        <x-news.stack :items="$sameCategory" class="thumbs" />
                    </section>
                @endif
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="rel-section">
                <x-site.section-header :title="__('site.related')" />
                <div class="row4 rows-sm">
                    @foreach ($related as $item)
                        <x-news.card :news="$item" time />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Within thumb's reach on phones. --}}
    <div x-data="share(@js($news->url()), @js($news->title))" class="sharebar">
        <button type="button" x-on:click="send()"><i aria-hidden="true">↗</i>{{ __('site.share') }}</button>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($news->url()) }}" target="_blank" rel="noopener"><i aria-hidden="true">f</i>{{ __('site.facebook') }}</a>
        <button type="button" x-on:click="copy()"><i aria-hidden="true">⧉</i><span x-show="! copied">{{ __('site.copy_link') }}</span><span x-cloak x-show="copied">{{ __('site.copied') }}</span></button>
        <button type="button" x-on:click="$store.reader.scale >= 1.4 ? $store.reader.resize(-1) : $store.reader.resize(1)"><i aria-hidden="true">{{ __('site.small_letter') }}</i>{{ __('site.large_letter') }} {{ __('site.text_size') }}</button>
    </div>
</x-layouts.site>
