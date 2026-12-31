@php
    $name = site_name();
    $words = explode(' ', $name);
    $last = count($words) > 1 ? array_pop($words) : null;
@endphp
<a href="{{ route('home') }}" {{ $attributes->class('inline-block font-serif font-bold leading-tight') }}>{{ implode(' ', $words) }}@if ($last) <span class="text-brand-ink">{{ $last }}</span>@endif</a>
