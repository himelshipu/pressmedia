<x-layouts.admin :title="__('preview.title')">
    <main class="mx-auto max-w-3xl space-y-6 px-4 py-10 sm:px-6">
        <h1 class="text-2xl font-semibold">{{ __('preview.title') }}</h1>

        <x-admin.card :title="__('preview.form')">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="title" :label="__('preview.field')" :hint="__('preview.hint')" />
                <x-admin.select name="choice" :label="__('preview.select')" :placeholder="__('preview.choose')"
                    :options="['a' => 'জাতীয়', 'b' => 'খেলা']" />
                <div class="sm:col-span-2">
                    <x-admin.textarea name="body" :label="__('preview.textarea')" rows="3" />
                </div>
                <x-admin.checkbox name="agree" :label="__('preview.checkbox')" />
            </div>
            <div class="mt-5 flex flex-wrap gap-2">
                <x-admin.button type="button" x-data x-on:click="$dispatch('open-modal', 'demo')">{{ __('preview.open_modal') }}</x-admin.button>
                <x-admin.button type="button" variant="secondary">{{ __('preview.secondary') }}</x-admin.button>
                <x-admin.button type="button" variant="danger">{{ __('preview.danger') }}</x-admin.button>
            </div>
        </x-admin.card>

        <x-admin.table>
            <x-slot:head><tr><th>{{ __('preview.name') }}</th><th>{{ __('preview.status') }}</th></tr></x-slot:head>
            <tr><td>রাকিব হাসান</td><td><x-admin.badge color="green">{{ __('preview.active') }}</x-admin.badge></td></tr>
            <tr><td>তানজিলা রহমান</td><td><x-admin.badge>{{ __('preview.inactive') }}</x-admin.badge></td></tr>
        </x-admin.table>

        <x-admin.card flush>
            <x-admin.empty-state :title="__('preview.empty_title')" :text="__('preview.empty_text')" />
        </x-admin.card>

        <x-admin.modal name="demo" :title="__('preview.modal_title')">
            {{ __('preview.modal_text') }}
            <x-slot:footer>
                <form method="dialog"><x-admin.button variant="secondary">{{ __('preview.close') }}</x-admin.button></form>
            </x-slot:footer>
        </x-admin.modal>
    </main>
</x-layouts.admin>
