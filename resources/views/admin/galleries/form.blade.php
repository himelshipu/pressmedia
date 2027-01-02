@php
    use App\Enums\GalleryType;

    $video = $gallery->type === GalleryType::Video;
@endphp
<x-admin.layout :title="$gallery->exists ? __('galleries.edit.'.$gallery->type->value) : __('galleries.new.'.$gallery->type->value)">
    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" class="space-y-4">
            @csrf
            @if ($gallery->exists) @method('PUT') @else <input type="hidden" name="type" value="{{ $gallery->type->value }}"> @endif

            <x-admin.input name="title" :label="__('galleries.name')" :value="$gallery->title" required maxlength="255" data-bijoy />

            @if ($video)
                <x-admin.textarea name="videos" :label="__('galleries.links')" :value="$videos" :hint="__('galleries.links_hint')" rows="6" required />
            @else
                <div x-data="galleryPhotos(@js($photos))" x-on:media-picked.window="receive($event.detail)" class="space-y-2">
                    <p class="text-sm font-medium text-neutral-700">{{ __('galleries.photos') }}</p>
                    <ul class="space-y-2">
                        <template x-for="(photo, index) in photos" x-bind:key="photo.key">
                            <li class="flex flex-wrap items-center gap-2 rounded-md bg-neutral-50 p-2">
                                <img x-bind:src="photo.thumb" alt="" width="96" height="54" class="aspect-video w-24 rounded object-cover">
                                <input type="hidden" x-bind:name="`photos[${index}][media]`" x-bind:value="photo.media">
                                <input type="text" x-bind:name="`photos[${index}][caption]`" x-model="photo.caption" maxlength="255" data-bijoy
                                    placeholder="{{ __('news.caption') }}" aria-label="{{ __('news.caption') }}" class="form-control min-w-40 flex-1">
                                <span class="ml-auto flex gap-1">
                                    <x-admin.button type="button" variant="ghost" x-on:click="move(index, -1)" x-bind:disabled="index === 0" aria-label="{{ __('galleries.up') }}">↑</x-admin.button>
                                    <x-admin.button type="button" variant="ghost" x-on:click="move(index, 1)" x-bind:disabled="index === photos.length - 1" aria-label="{{ __('galleries.down') }}">↓</x-admin.button>
                                    <x-admin.button type="button" variant="ghost" x-on:click="photos.splice(index, 1)" aria-label="{{ __('media.remove') }}">✕</x-admin.button>
                                </span>
                            </li>
                        </template>
                    </ul>
                    <x-admin.button type="button" variant="secondary" x-on:click="$dispatch('pick-media', { target: 'gallery' })">
                        <x-admin.icon name="image" class="size-4!" /> {{ __('galleries.add_photo') }}
                    </x-admin.button>
                    @error('photos') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            @endif

            <x-admin.media-picker name="cover_id" :label="__('galleries.cover')" :media="$cover" />
            <x-admin.input name="slug" :label="__('galleries.slug')" :value="$gallery->slug" :hint="__('galleries.slug_hint')" maxlength="150" />
            <x-admin.checkbox name="is_published" :label="__('galleries.publish')" :checked="! $gallery->exists || $gallery->published_at !== null" />

            <div class="flex flex-wrap gap-2 pt-2">
                <x-admin.button>{{ __('common.save') }}</x-admin.button>
                <x-admin.button variant="secondary" :href="route('admin.galleries.index', ['type' => $gallery->type->value])">{{ __('common.cancel') }}</x-admin.button>
            </div>
        </form>
    </x-admin.card>

    <x-admin.media-library />

    @if ($gallery->exists)
        @can('news.delete')
            <x-admin.delete-button :action="route('admin.galleries.destroy', $gallery)" :name="$gallery->title" class="mt-4" />
        @endcan
    @endif
</x-admin.layout>
