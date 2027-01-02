<x-admin.form-page :title="$category->exists ? __('categories.edit') : __('categories.new')"
    :action="$category->exists ? route('admin.categories.update', $category) : route('admin.categories.store')"
    :method="$category->exists ? 'PUT' : 'POST'" :back="route('admin.categories.index')" :back-label="__('categories.title')"
    :delete="$category->exists ? route('admin.categories.destroy', $category) : null" :name="$category->name">
    <x-admin.card :title="__('common.details')">
        <div class="grid gap-4 md:grid-cols-2">
            <x-admin.input name="name" :label="__('categories.name')" :value="$category->name" required maxlength="100" />
            <x-admin.input name="slug" :label="__('categories.slug')" :value="$category->slug" :hint="__('categories.slug_hint')" required maxlength="100" />
            <div class="md:col-span-2">
                <x-admin.input name="description" :label="__('categories.description')" :value="$category->description" :hint="__('categories.description_hint')" maxlength="255" />
            </div>
        </div>
    </x-admin.card>

    <x-slot:side>
        <x-admin.card :title="__('common.settings')">
            <div class="space-y-5">
                <x-admin.select name="parent_id" :label="__('categories.parent')" :options="$parents" :value="$category->parent_id" :placeholder="__('categories.no_parent')" />
                <x-admin.checkbox name="is_active" :label="__('categories.visible')" :checked="$category->is_active" />
                <x-admin.color :label="__('categories.use_color')" :value="$category->color" />
            </div>
        </x-admin.card>
    </x-slot:side>
</x-admin.form-page>
