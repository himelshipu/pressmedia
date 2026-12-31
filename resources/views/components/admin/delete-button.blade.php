@props(['action', 'name', 'id' => 'delete'])
{{-- A delete action behind a confirmation dialog. --}}
<div {{ $attributes }}>
    <x-admin.button type="button" variant="ghost" class="text-red-700! hover:bg-red-50!" x-data x-on:click="$dispatch('open-modal', '{{ $id }}')">
        {{ __('common.delete') }}
    </x-admin.button>

    <x-admin.modal :name="$id" :title="__('common.confirm_title')">
        {{ __('common.confirm_delete', ['name' => $name]) }}
        <x-slot:footer>
            <form method="dialog"><x-admin.button variant="secondary">{{ __('common.cancel') }}</x-admin.button></form>
            <form method="POST" action="{{ $action }}">
                @csrf
                @method('DELETE')
                <x-admin.button variant="danger">{{ __('common.delete') }}</x-admin.button>
            </form>
        </x-slot:footer>
    </x-admin.modal>
</div>
