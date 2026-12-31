@props(['title', 'url' => null, 'links' => [], 'short' => false])
<div {{ $attributes->class('sec-h') }}>
    <h2>@if ($url)<a href="{{ $url }}">{{ $title }}</a>@else{{ $title }}@endif</h2>
    @if ($links)
        <div class="subcats">
            @foreach ($links as $label => $link)
                <a href="{{ $link }}">{{ $label }}</a>
            @endforeach
        </div>
    @endif
    @if ($url)
        <a href="{{ $url }}">{{ __($short ? 'site.all_short' : 'site.all_of') }} →</a>
    @endif
</div>
