@php $color = setting('theme_color'); @endphp
@if (is_string($color) && preg_match('/^#(?:[0-9a-fA-F]{3}){1,2}$/', $color))
    {{-- The default colour keeps the exact shades of the design; another one derives its own. --}}
    <style>:root { --brand: {{ $color }}; }@if (strtolower($color) !== config('pressmedia.settings.theme_color.default')) :root:not(.dark) { --brand-soft: color-mix(in srgb, {{ $color }} 10%, #fff); } :root { --brand-2: color-mix(in srgb, {{ $color }} 78%, #3ad0ff); --brand-light: color-mix(in srgb, {{ $color }} 30%, #b8ecff); }@endif</style>
@endif
