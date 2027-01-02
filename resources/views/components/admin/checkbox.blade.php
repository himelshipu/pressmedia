{{-- A yes/no field, drawn as a switch. --}}
@props(['name', 'label', 'checked' => false, 'description' => null])
@php $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name)); @endphp
<label for="{{ $id }}" class="flex cursor-pointer items-center justify-between gap-4">
    <span class="min-w-0">
        <span class="block font-semibold">{{ $label }}</span>
        @if ($description)
            <span class="block text-xs text-neutral-500">{{ $description }}</span>
        @endif
    </span>
    <input {{ $attributes->class('switch') }} id="{{ $id }}" name="{{ $name }}" type="checkbox" role="switch" value="1"
        @checked(old(str_replace(['[', ']'], ['.', ''], $name), $checked))>
</label>
