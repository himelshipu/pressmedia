@props(['paginator'])
@if ($paginator->hasPages())
    <nav class="mt-8 flex justify-center gap-3" aria-label="{{ __('site.pages') }}">
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-md border border-neutral-300 px-5 py-2.5 font-semibold hover:border-brand-ink dark:border-neutral-700">← {{ __('site.previous') }}</a>
        @endif
        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-md bg-brand px-5 py-2.5 font-semibold text-white hover:bg-brand-strong">{{ __('site.next') }} →</a>
        @endif
    </nav>
@endif
