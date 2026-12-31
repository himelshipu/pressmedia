@php $color = setting('theme_color'); @endphp
@if (is_string($color) && preg_match('/^#(?:[0-9a-fA-F]{3}){1,2}$/', $color))
    <style>:root { --brand: {{ $color }}; }</style>
@endif
