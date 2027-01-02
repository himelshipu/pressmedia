{{-- An optional colour: a switch, then ready colours and the free picker. --}}
@props(['name' => 'color', 'label', 'value' => null])
<div x-data="{ use: @js((bool) old($name, $value)), color: @js(old($name, $value) ?? '#0b4f6c') }">
    <label class="flex cursor-pointer items-center justify-between gap-4">
        <span class="font-semibold">{{ $label }}</span>
        <input type="checkbox" role="switch" class="switch" x-model="use">
    </label>
    <div x-show="use" x-cloak class="mt-3 flex flex-wrap items-center gap-2">
        @foreach (['#0b4f6c', '#b91c1c', '#c2410c', '#15803d', '#1d4ed8', '#7e22ce', '#be185d', '#111827'] as $swatch)
            <button type="button" x-on:click="color = '{{ $swatch }}'" x-bind:aria-pressed="color.toLowerCase() === '{{ $swatch }}'" aria-label="{{ $swatch }}"
                class="size-7 cursor-pointer rounded-full ring-offset-2 aria-pressed:ring-2 aria-pressed:ring-neutral-900" style="background: {{ $swatch }}"></button>
        @endforeach
        <input type="color" name="{{ $name }}" x-model="color" x-bind:disabled="! use" aria-label="{{ $label }}" class="size-8 cursor-pointer rounded-lg border border-neutral-200 bg-white p-0.5">
    </div>
</div>
