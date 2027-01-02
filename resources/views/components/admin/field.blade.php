@props(['id', 'label', 'errorKey', 'hint' => null])
<div>
    <label for="{{ $id }}" id="{{ $id }}-label" class="field-label">{{ $label }}</label>
    <div class="mt-1.5">{{ $slot }}</div>
    @error($errorKey)
        <p id="{{ $id }}-error" class="mt-1.5 text-[13px] text-red-700">{{ $message }}</p>
    @else
        @if ($hint)
            <p class="mt-1.5 text-[13px] text-neutral-500">{{ $hint }}</p>
        @endif
    @enderror
</div>
