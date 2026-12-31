@props(['name', 'label', 'checked' => false])
@php $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name)); @endphp
<label for="{{ $id }}" class="flex items-center gap-2.5 text-sm text-neutral-700">
    <input {{ $attributes->class('size-4 rounded border-neutral-300 accent-brand') }}
        id="{{ $id }}" name="{{ $name }}" type="checkbox" value="1"
        @checked(old(str_replace(['[', ']'], ['.', ''], $name), $checked))>
    <span>{{ $label }}</span>
</label>
