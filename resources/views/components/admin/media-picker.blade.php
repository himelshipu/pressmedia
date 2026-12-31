@props(['name', 'label', 'media' => null])
{{-- A form field that holds a media id. The page must include <x-admin.media-library />. --}}
<div x-data="mediaField(@js($name), @js($media?->toPicker()))" x-on:media-picked.window="receive($event.detail)">
    <p class="text-sm font-medium text-neutral-700">{{ $label }}</p>
    <input type="hidden" name="{{ $name }}" x-bind:value="media?.id ?? ''">

    <div class="mt-1.5">
        <img x-cloak x-show="media" x-bind:src="media?.thumb" x-bind:alt="media?.alt" class="mb-2 aspect-video w-full rounded-lg border border-neutral-200 object-cover">
        <div class="flex gap-2">
            <x-admin.button type="button" variant="secondary" x-on:click="$dispatch('pick-media', { target: name })">
                <x-admin.icon name="image" class="size-4!" />
                <span x-text="media ? @js(__('media.change')) : @js(__('media.choose'))"></span>
            </x-admin.button>
            <x-admin.button type="button" variant="ghost" x-cloak x-show="media" x-on:click="media = null; $dispatch('input')">{{ __('media.remove') }}</x-admin.button>
        </div>
    </div>
    @error($name) <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
