<x-admin.layout :title="$reporter->exists ? __('reporters.edit') : __('reporters.new')">
    <x-admin.card class="max-w-2xl">
        <form method="POST" enctype="multipart/form-data" class="space-y-4"
            action="{{ $reporter->exists ? route('admin.reporters.update', $reporter) : route('admin.reporters.store') }}">
            @csrf
            @if ($reporter->exists) @method('PUT') @endif

            <div class="flex items-center gap-4" x-data="{ preview: null }">
                <img x-cloak x-show="preview" x-bind:src="preview" alt="" width="64" height="64" class="size-16 rounded-full object-cover">
                <x-admin.avatar x-show="! preview" :src="$reporter->photoUrl()" :name="$reporter->name ?? '?'" class="size-16!" />
                <div class="min-w-0 flex-1">
                    <x-admin.input type="file" name="photo" :label="__('reporters.photo')" accept="image/jpeg,image/png,image/webp"
                        :hint="__('reporters.photo_hint', ['size' => (int) (config('pressmedia.uploads.max_kilobytes') / 1024)])"
                        x-on:change="preview = $el.files[0] ? URL.createObjectURL($el.files[0]) : null" />
                </div>
            </div>
            @if ($reporter->photo)
                <x-admin.checkbox name="remove_photo" :label="__('reporters.remove_photo')" />
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="name" :label="__('reporters.name')" :value="$reporter->name" required maxlength="100" />
                <x-admin.input name="designation" :label="__('reporters.designation')" :value="$reporter->designation" maxlength="100" />
            </div>
            <x-admin.input name="slug" :label="__('reporters.slug')" :value="$reporter->slug" :hint="__('reporters.slug_hint')" />
            <x-admin.textarea name="bio" :label="__('reporters.bio')" :value="$reporter->bio" maxlength="2000" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="facebook" type="url" :label="__('reporters.facebook')" :value="$reporter->facebook" />
                <x-admin.input name="twitter" type="url" :label="__('reporters.twitter')" :value="$reporter->twitter" />
            </div>
            <x-admin.input name="email_public" type="email" :label="__('reporters.email')" :value="$reporter->email_public" :hint="__('reporters.email_hint')" />
            <x-admin.checkbox name="is_active" :label="__('common.active')" :checked="$reporter->is_active" />

            <div class="flex flex-wrap gap-2 pt-2">
                <x-admin.button>{{ __('common.save') }}</x-admin.button>
                <x-admin.button variant="secondary" :href="route('admin.reporters.index')">{{ __('common.cancel') }}</x-admin.button>
            </div>
        </form>
    </x-admin.card>

    @if ($reporter->exists)
        <x-admin.delete-button :action="route('admin.reporters.destroy', $reporter)" :name="$reporter->name" class="mt-4" />
    @endif
</x-admin.layout>
