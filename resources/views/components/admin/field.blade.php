@props(['id', 'label', 'errorKey', 'hint' => null])
<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-neutral-700">{{ $label }}</label>
    <div class="mt-1.5">{{ $slot }}</div>
    @error($errorKey)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @else
        @if ($hint)
            <p class="mt-1.5 text-sm text-neutral-500">{{ $hint }}</p>
        @endif
    @enderror
</div>
