{{-- items: label => url, the last one without a url. --}}
@props(['items'])
<nav aria-label="{{ __('site.breadcrumbs') }}" {{ $attributes->class('text-sm text-neutral-500') }}>
    <ol class="flex flex-wrap items-center gap-1.5">
        <li><a href="{{ route('home') }}" class="hover:text-brand-ink">{{ __('site.home') }}</a></li>
        @foreach ($items as $label => $url)
            <li aria-hidden="true">›</li>
            <li>
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-brand-ink">{{ $label }}</a>
                @else
                    <span aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
