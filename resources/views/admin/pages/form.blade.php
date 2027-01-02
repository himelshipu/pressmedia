<x-admin.form-page :title="$page->exists ? __('pages.edit') : __('pages.new')"
    :action="$page->exists ? route('admin.pages.update', $page) : route('admin.pages.store')"
    :method="$page->exists ? 'PUT' : 'POST'" :back="route('admin.pages.index')" :back-label="__('pages.title')"
    :delete="$page->exists ? route('admin.pages.destroy', $page) : null" :name="$page->title">
    <x-admin.card>
        <div class="space-y-4">
            <x-admin.input name="title" :label="__('pages.name')" :value="$page->title" required maxlength="150" data-bijoy />
            <x-admin.editor name="body" :label="__('pages.body')" :value="$page->body" />
        </div>
    </x-admin.card>

    <x-slot:side>
        <x-admin.card :title="__('common.settings')">
            <div class="space-y-4">
                <x-admin.input name="slug" :label="__('pages.slug')" :value="$page->slug" :hint="__('pages.slug_hint')" required maxlength="150" />
                <p class="text-neutral-500">{{ __('pages.empty_hint') }}</p>
            </div>
        </x-admin.card>
    </x-slot:side>

    <x-slot:after><x-admin.media-library /></x-slot:after>
</x-admin.form-page>
