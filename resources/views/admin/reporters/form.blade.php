<x-admin.form-page :title="$reporter->exists ? __('reporters.edit') : __('reporters.new')"
    :action="$reporter->exists ? route('admin.reporters.update', $reporter) : route('admin.reporters.store')"
    :method="$reporter->exists ? 'PUT' : 'POST'" :back="route('admin.reporters.index')" :back-label="__('reporters.title')"
    :delete="$reporter->exists ? route('admin.reporters.destroy', $reporter) : null" :name="$reporter->name" enctype="multipart/form-data">
    <x-admin.card :title="__('common.details')">
        <div class="grid gap-4 md:grid-cols-2">
            <x-admin.input name="name" :label="__('reporters.name')" :value="$reporter->name" required maxlength="100" />
            <x-admin.input name="designation" :label="__('reporters.designation')" :value="$reporter->designation" maxlength="100" />
            <div class="md:col-span-2">
                <x-admin.input name="slug" :label="__('reporters.slug')" :value="$reporter->slug" :hint="__('reporters.slug_hint')" />
            </div>
            <div class="md:col-span-2">
                <x-admin.textarea name="bio" :label="__('reporters.bio')" :value="$reporter->bio" rows="6" maxlength="2000" />
            </div>
            <x-admin.input name="facebook" type="url" :label="__('reporters.facebook')" :value="$reporter->facebook" />
            <x-admin.input name="twitter" type="url" :label="__('reporters.twitter')" :value="$reporter->twitter" />
            <div class="md:col-span-2">
                <x-admin.input name="email_public" type="email" :label="__('reporters.email')" :value="$reporter->email_public" :hint="__('reporters.email_hint')" />
            </div>
        </div>
    </x-admin.card>

    <x-slot:side>
        <x-admin.card>
            <div class="space-y-4" x-data="{ preview: null }">
                <div class="flex justify-center">
                    <img x-cloak x-show="preview" x-bind:src="preview" alt="" width="128" height="128" class="size-32 rounded-full object-cover">
                    <x-admin.avatar x-show="! preview" :src="$reporter->photoUrl()" :name="$reporter->name ?? '?'" class="size-32! text-4xl" />
                </div>
                <x-admin.input type="file" name="photo" :label="__('reporters.photo')" accept="image/jpeg,image/png,image/webp"
                    :hint="__('reporters.photo_hint', ['size' => (int) (config('pressmedia.uploads.max_kilobytes') / 1024)])"
                    x-on:change="preview = $el.files[0] ? URL.createObjectURL($el.files[0]) : null" />
                @if ($reporter->photo)
                    <x-admin.checkbox name="remove_photo" :label="__('reporters.remove_photo')" />
                @endif
            </div>
        </x-admin.card>
        <x-admin.card :title="__('common.settings')">
            <x-admin.checkbox name="is_active" :label="__('common.active')" :checked="$reporter->is_active" />
        </x-admin.card>
    </x-slot:side>
</x-admin.form-page>
