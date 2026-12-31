@props(['section', 'news'])
<section>
    <a href="{{ route('event', $section->event->slug) }}" class="mb-5 flex flex-wrap items-center gap-x-4 gap-y-1 rounded-lg bg-brand px-4 py-3 text-white"
        @if ($section->event->color) style="background-color: {{ $section->event->color }}" @endif>
        <span class="rounded-full bg-white/20 px-3 py-0.5 text-sm font-semibold">{{ __('site.special_event') }}</span>
        <h2 class="font-serif text-xl font-bold">{{ $section->heading() }}</h2>
        <span class="text-sm">{{ __('site.all_in_one') }} →</span>
    </a>
    <x-home.body :news="$news" :style="$section->style ?: 'grid'" />
</section>
