{{-- items: label => url; the current section has no url or is the last one. --}}
@props(['items', 'highlight' => null])
<nav aria-label="{{ __('site.breadcrumbs') }}" {{ $attributes->class('crumb') }}>
    <ol>
        <li><a href="{{ route('home') }}">{{ __('site.home') }}</a></li>
        @foreach ($items as $label => $url)
            <li aria-hidden="true">›</li>
            <li>
                @if ($url)
                    <a href="{{ $url }}" @class(['here' => $label === $highlight])>{{ $label }}</a>
                @else
                    <span aria-current="page" @class(['here' => $label === $highlight])>{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
