{{-- A state, shown as a coloured chip. --}}
@props(['color' => 'gray'])
<span {{ $attributes->class(['chip', 'chip-'.(in_array($color, ['green', 'amber', 'red', 'blue', 'brand'], true) ? $color : 'gray')]) }}>{{ $slot }}</span>
