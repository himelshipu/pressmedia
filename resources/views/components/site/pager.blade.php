@props(['paginator'])
@if ($paginator->hasPages())
    <nav class="pager" aria-label="{{ __('site.pages') }}">
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn ghost">← {{ __('site.previous') }}</a>
        @endif
        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn">{{ __('site.next') }} →</a>
        @endif
    </nav>
@endif
