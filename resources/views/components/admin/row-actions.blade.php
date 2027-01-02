{{-- The buttons at the end of a table row. --}}
@props(['edit' => null, 'delete' => null, 'name' => ''])
<div {{ $attributes->class('flex items-center justify-end gap-1') }}>
    {{ $slot }}
    @if ($edit)
        <a href="{{ $edit }}" class="btn btn-secondary btn-sm row-edit">{{ __('common.edit') }}</a>
    @endif
    @if ($delete)
        <button type="button" x-data data-url="{{ $delete }}" data-name="{{ $name }}" x-on:click="$dispatch('ask-delete', { url: $el.dataset.url, name: $el.dataset.name })"
            class="flex size-[34px] cursor-pointer items-center justify-center rounded-lg text-neutral-500 hover:bg-red-50 hover:text-red-700" title="{{ __('common.delete') }}">
            <x-admin.icon name="trash" class="size-4!" /><span class="sr-only">{{ __('common.delete') }} {{ $name }}</span>
        </button>
    @endif
</div>
