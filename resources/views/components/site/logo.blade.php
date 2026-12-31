@php
    $name = site_name();
    $image = setting('logo');
    $words = explode(' ', $name);
    $last = count($words) > 1 ? array_pop($words) : null;
@endphp
<a href="{{ route('home') }}" {{ $attributes->class('logo') }}>
    @if ($image)
        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image) }}" alt="{{ $name }}" width="260" height="46">
    @else
        {{ implode(' ', $words) }}@if ($last) <span>{{ $last }}</span>@endif
    @endif
</a>
