{{-- One per page. Opens on "pick-media" and answers with "media-picked". --}}
<dialog x-data="mediaLibrary(@js(['url' => route('admin.media.index'), 'tooLarge' => __('media.too_large'), 'failed' => __('common.save_failed')]))"
    x-on:pick-media.window="open($event.detail.target)" x-on:click.self="$el.close()" aria-labelledby="media-library-title"
    class="m-auto h-[85vh] w-[calc(100%-1.5rem)] max-w-4xl flex-col overflow-hidden rounded-2xl p-0 shadow-xl backdrop:bg-neutral-900/50 open:flex">
    <div class="flex items-center justify-between gap-3 border-b border-neutral-200 px-4 py-3 sm:px-5">
        <h2 id="media-library-title" class="text-lg font-semibold">{{ __('media.library') }}</h2>
        <button type="button" x-on:click="$root.close()" class="rounded-lg p-1.5 text-neutral-500 hover:bg-neutral-100">
            <x-admin.icon name="close" /><span class="sr-only">{{ __('admin.layout.dismiss') }}</span>
        </button>
    </div>

    <div class="flex-1 space-y-4 overflow-y-auto p-4 sm:p-5"
        x-on:dragover.prevent="dragging = true" x-on:dragleave="dragging = false"
        x-on:drop.prevent="dragging = false; upload($event.dataTransfer.files)">
        <label class="flex cursor-pointer flex-col items-center rounded-xl border-2 border-dashed px-4 py-5 text-center text-sm"
            x-bind:class="dragging ? 'border-brand bg-brand-soft' : 'border-neutral-300'">
            <span class="font-semibold" x-text="uploading ? @js(__('media.uploading')) : @js(__('media.upload'))"></span>
            <span class="mt-1 text-neutral-500">{{ __('media.upload_hint', ['size' => (int) (config('pressmedia.uploads.max_kilobytes') / 1024)]) }}</span>
            <input type="file" accept="image/jpeg,image/png,image/webp" multiple class="sr-only" x-on:change="upload($el.files); $el.value = ''">
        </label>

        <p x-cloak x-show="error" x-text="error" role="alert" class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-800"></p>

        <input type="search" class="form-control" placeholder="{{ __('media.search') }}" aria-label="{{ __('media.search') }}"
            x-model="search" x-on:input.debounce.300ms="load(true)" x-on:keydown.enter.prevent>

        <ul class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <template x-for="item in items" x-bind:key="item.id">
                <li>
                    <button type="button" x-on:click="selected = { ...item }" x-on:dblclick="choose(item)"
                        x-bind:aria-pressed="selected?.id === item.id"
                        class="block w-full overflow-hidden rounded-lg border-2"
                        x-bind:class="selected?.id === item.id ? 'border-brand' : 'border-transparent'">
                        <img x-bind:src="item.thumb" x-bind:alt="item.alt" loading="lazy" class="aspect-[4/3] w-full bg-neutral-100 object-cover">
                    </button>
                </li>
            </template>
        </ul>
        <p x-cloak x-show="loaded && ! items.length" class="py-6 text-center text-sm text-neutral-500">{{ __('media.empty') }}</p>
        <div x-cloak x-show="more" class="text-center">
            <x-admin.button type="button" variant="secondary" x-on:click="load()">{{ __('media.more') }}</x-admin.button>
        </div>
    </div>

    <div x-cloak x-show="selected" class="flex flex-wrap items-end gap-3 border-t border-neutral-200 bg-neutral-50 p-4">
        <label class="min-w-48 flex-1 text-sm font-medium text-neutral-700">{{ __('media.alt') }}
            <input type="text" maxlength="255" class="form-control mt-1" x-bind:value="selected?.alt"
                x-on:input="selected && (selected.alt = $el.value)" x-on:keydown.enter.prevent="choose(selected)">
        </label>
        <x-admin.button type="button" x-on:click="choose(selected)">{{ __('media.use') }}</x-admin.button>
    </div>
</dialog>
