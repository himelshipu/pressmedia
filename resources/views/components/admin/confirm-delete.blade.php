{{-- One dialog for every delete button: $dispatch('ask-delete', { url, name }). --}}
<div x-data="{ url: '', name: '' }" x-on:ask-delete.window="url = $event.detail.url; name = $event.detail.name; $dispatch('open-modal', 'confirm-delete')">
    <x-admin.modal name="confirm-delete" :title="__('common.confirm_title')">
        <p x-text="@js(__('common.confirm_delete', ['name' => '%'])).replace('%', name)"></p>
        <x-slot:footer>
            <form method="dialog"><x-admin.button variant="secondary">{{ __('common.cancel') }}</x-admin.button></form>
            <form method="POST" x-bind:action="url">
                @csrf
                @method('DELETE')
                <x-admin.button variant="danger">{{ __('common.delete') }}</x-admin.button>
            </form>
        </x-slot:footer>
    </x-admin.modal>
</div>
