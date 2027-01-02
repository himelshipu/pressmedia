@props(['name', 'title'])
{{-- Open with: $dispatch('open-modal', 'name'). The native dialog handles focus and Escape. --}}
<dialog x-data x-on:open-modal.window="$event.detail === '{{ $name }}' && $el.showModal()"
    x-on:click.self="$el.close()" aria-labelledby="modal-{{ $name }}-title"
    {{ $attributes->class('m-auto w-[calc(100%-2rem)] max-w-lg rounded-[14px] p-0 shadow-xl backdrop:bg-neutral-900/50') }}>
    <div class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <h2 id="modal-{{ $name }}-title" class="text-lg font-semibold">{{ $title }}</h2>
            <form method="dialog">
                <button type="submit" class="-mt-1 -mr-1 rounded-lg p-1.5 text-neutral-500 hover:bg-neutral-100">
                    <x-admin.icon name="close" />
                    <span class="sr-only">{{ __('admin.layout.dismiss') }}</span>
                </button>
            </form>
        </div>
        <div class="mt-4 text-sm text-neutral-700">{{ $slot }}</div>
        @isset($footer)
            <div class="mt-6 flex flex-wrap justify-end gap-2">{{ $footer }}</div>
        @endisset
    </div>
</dialog>
