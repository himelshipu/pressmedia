@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
@php
    $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name));
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
@endphp
<x-admin.field :id="$id" :label="$label" :error-key="$errorKey" :hint="$hint">
    <input {{ $attributes->class(['form-control', 'form-control-invalid' => $errors->has($errorKey)]) }}
        id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password' && $type !== 'file') value="{{ old($errorKey, $value) }}" @endif
        @error($errorKey) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
</x-admin.field>
