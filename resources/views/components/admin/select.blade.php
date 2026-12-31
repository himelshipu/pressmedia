@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null, 'hint' => null])
@php
    $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name));
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $selected = (string) old($errorKey, $value instanceof \BackedEnum ? $value->value : $value);
@endphp
<x-admin.field :id="$id" :label="$label" :error-key="$errorKey" :hint="$hint">
    <select {{ $attributes->class(['form-control', 'form-control-invalid' => $errors->has($errorKey)]) }}
        id="{{ $id }}" name="{{ $name }}"
        @error($errorKey) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</x-admin.field>
