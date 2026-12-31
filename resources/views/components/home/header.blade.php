@props(['title', 'url' => null, 'links' => []])
<div {{ $attributes->class('flex flex-wrap items-baseline justify-between gap-x-5 gap-y-1 border-t-2 border-ink pt-2 dark:border-neutral-600') }}>
    <div class="flex flex-wrap items-baseline gap-x-4">
        <h2 class="font-serif text-2xl font-bold">
            @if ($url) <a href="{{ $url }}" class="hover:text-brand-ink">{{ $title }}</a> @else {{ $title }} @endif
        </h2>
        @foreach ($links as $label => $link)
            <a href="{{ $link }}" class="text-sm text-neutral-600 hover:text-brand-ink dark:text-neutral-400">{{ $label }}</a>
        @endforeach
    </div>
    @if ($url)
        <a href="{{ $url }}" class="text-sm font-semibold text-brand-ink hover:underline">{{ __('site.all_of') }} →</a>
    @endif
</div>
