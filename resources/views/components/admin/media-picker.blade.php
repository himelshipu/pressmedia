{{-- "hero" shows it the way it sits in a story: full width, above the text. --}}
@props(['name', 'label', 'media' => null, 'hero' => false, 'card' => false])
{{-- A form field that holds a media id. The page must include <x-admin.media-library />. --}}
<div x-data="mediaField(@js($name), @js($media?->toPicker()))" x-on:media-picked.window="receive($event.detail)">
    <input type="hidden" name="{{ $name }}" x-bind:value="media?.id ?? ''">
    @if ($card)
        <div class="mb-3 flex items-center justify-between gap-3">
            <h2 class="font-bold">{{ $label }}</h2>
            <button type="button" x-cloak x-show="media" x-on:click="$dispatch('pick-media', { target: name })" class="cursor-pointer font-semibold text-brand">{{ __('news.change') }}</button>
        </div>
        <button type="button" x-show="! media" x-on:click="$dispatch('pick-media', { target: name })"
            class="flex aspect-video w-full cursor-pointer flex-col items-center justify-center gap-2 rounded-[10px] border border-dashed border-neutral-300 bg-neutral-50 font-semibold text-neutral-500 hover:border-brand hover:text-brand">
            <x-admin.icon name="image" class="size-6!" /> {{ __('media.choose') }}
        </button>
        <div x-cloak x-show="media">
            <img x-bind:src="media?.url" x-bind:alt="media?.alt" width="640" height="360" class="aspect-video w-full rounded-[10px] object-cover">
            <button type="button" x-on:click="media = null; $dispatch('input')" class="mt-1.5 cursor-pointer text-xs text-neutral-500 hover:text-red-700">{{ __('media.remove') }}</button>
        </div>
    @elseif ($hero)
        <button type="button" x-show="! media" x-on:click="$dispatch('pick-media', { target: name })"
            class="flex w-full items-center justify-center gap-2 rounded-md bg-neutral-100 py-8 text-sm font-semibold text-neutral-500 hover:bg-neutral-200 hover:text-neutral-900">
            <x-admin.icon name="image" />
            {{ $label }}
        </button>
        <div x-cloak x-show="media" class="relative">
            <img x-bind:src="media?.url" x-bind:alt="media?.alt" class="aspect-video w-full rounded-md object-cover">
            <div class="absolute top-2 right-2 flex gap-1">
                <x-admin.button type="button" variant="secondary" x-on:click="$dispatch('pick-media', { target: name })">{{ __('media.change') }}</x-admin.button>
                <x-admin.button type="button" variant="secondary" x-on:click="media = null; $dispatch('input')">{{ __('media.remove') }}</x-admin.button>
            </div>
        </div>
    @else
        <p class="text-sm font-medium text-neutral-700">{{ $label }}</p>
        <div class="mt-1.5">
            <img x-cloak x-show="media" x-bind:src="media?.thumb" x-bind:alt="media?.alt" class="mb-2 aspect-video w-full max-w-sm rounded-md object-cover">
            <div class="flex gap-2">
                <x-admin.button type="button" variant="secondary" x-on:click="$dispatch('pick-media', { target: name })">
                    <x-admin.icon name="image" class="size-4!" />
                    <span x-text="media ? @js(__('media.change')) : @js(__('media.choose'))"></span>
                </x-admin.button>
                <x-admin.button type="button" variant="ghost" x-cloak x-show="media" x-on:click="media = null; $dispatch('input')">{{ __('media.remove') }}</x-admin.button>
            </div>
        </div>
    @endif
    @error($name) <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
