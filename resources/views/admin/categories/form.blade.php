<x-admin.layout :title="$category->exists ? __('categories.edit') : __('categories.new')">
    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="space-y-4">
            @csrf
            @if ($category->exists) @method('PUT') @endif

            <x-admin.input name="name" :label="__('categories.name')" :value="$category->name" required maxlength="100" />
            <x-admin.input name="slug" :label="__('categories.slug')" :value="$category->slug" :hint="__('categories.slug_hint')" required maxlength="100" />
            <x-admin.input name="description" :label="__('categories.description')" :value="$category->description" :hint="__('categories.description_hint')" maxlength="255" />
            <x-admin.select name="parent_id" :label="__('categories.parent')" :options="$parents" :value="$category->parent_id" :placeholder="__('categories.no_parent')" />

            <div x-data="{ use: @js((bool) old('color', $category->color)), color: @js(old('color', $category->color) ?? '#0b4f6c') }">
                <label class="flex items-center gap-2.5 text-sm text-neutral-700">
                    <input type="checkbox" x-model="use" class="size-4 accent-brand">
                    {{ __('categories.use_color') }}
                </label>
                <input type="color" name="color" x-model="color" x-show="use" x-bind:disabled="! use" aria-label="{{ __('categories.color') }}"
                    class="mt-2 h-10 w-20 cursor-pointer rounded-lg border border-neutral-300 bg-white p-1">
            </div>

            <x-admin.checkbox name="is_active" :label="__('categories.visible')" :checked="$category->is_active" />

            <div class="flex flex-wrap gap-2 pt-2">
                <x-admin.button>{{ __('common.save') }}</x-admin.button>
                <x-admin.button variant="secondary" :href="route('admin.categories.index')">{{ __('common.cancel') }}</x-admin.button>
            </div>
        </form>
    </x-admin.card>

    @if ($category->exists)
        <x-admin.delete-button :action="route('admin.categories.destroy', $category)" :name="$category->name" class="mt-4" />
    @endif
</x-admin.layout>
