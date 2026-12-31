{{-- Picture beside the headline. "wide" adds the category and excerpt. --}}
@props(['news', 'wide' => false, 'level' => 3])
<article {{ $attributes->class(['group relative flex gap-3', 'sm:gap-5' => $wide]) }}>
    <x-news.image :media="$news->thumbnail" :alt="$news->title" :width="$wide ? 400 : 150" ratio="4/3" @class(['shrink-0 self-start', 'w-32 sm:w-64' => $wide, 'w-28' => ! $wide]) />
    <div class="min-w-0 flex-1">
        @if ($wide)
            <p class="text-sm font-semibold text-brand-ink">{{ $news->category->name }}</p>
        @endif
        <h{{ $level }} @class(['headline', 'text-base leading-7 sm:text-xl sm:leading-8' => $wide, 'text-base leading-6' => ! $wide])>
            <a href="{{ $news->url() }}" class="after:absolute after:inset-0">{{ $news->title }}</a>
        </h{{ $level }}>
        @if ($wide && $news->excerpt)
            <p class="mt-1 line-clamp-2 leading-7 text-neutral-600 max-sm:hidden dark:text-neutral-400">{{ $news->excerpt }}</p>
        @endif
        <x-news.meta :news="$news" class="mt-1" />
    </div>
</article>
