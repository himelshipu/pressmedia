@props(['name', 'label', 'value' => null, 'hint' => null, 'rows' => 4])
@php
    $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name));
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
@endphp
<x-admin.field :id="$id" :label="$label" :error-key="$errorKey" :hint="$hint">
    <textarea {{ $attributes->class(['form-control', 'form-control-invalid' => $errors->has($errorKey)]) }}
        id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
        @error($errorKey) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>{{ old($errorKey, $value) }}</textarea>
</x-admin.field>
