<x-admin.form-page :title="$event->exists ? __('events.edit') : __('events.new')"
    :action="$event->exists ? route('admin.events.update', $event) : route('admin.events.store')"
    :method="$event->exists ? 'PUT' : 'POST'" :back="route('admin.events.index')" :back-label="__('events.title')"
    :delete="$event->exists ? route('admin.events.destroy', $event) : null" :name="$event->name">
    <x-admin.card :title="__('common.details')">
        <div class="grid gap-4 md:grid-cols-2">
            <x-admin.input name="name" :label="__('events.name')" :value="$event->name" required maxlength="150" data-bijoy />
            <x-admin.input name="slug" :label="__('events.slug')" :value="$event->slug" :hint="__('events.slug_hint')" required maxlength="150" />
            <div class="md:col-span-2">
                <x-admin.textarea name="description" :label="__('events.description')" :value="$event->description" rows="5" maxlength="1000" data-bijoy />
            </div>
        </div>
    </x-admin.card>
    <x-admin.card>
        <x-admin.media-picker name="banner_id" :label="__('events.banner')" :media="$banner" />
    </x-admin.card>

    <x-slot:side>
        <x-admin.card :title="__('common.settings')">
            <div class="space-y-5">
                <x-admin.checkbox name="is_active" :label="__('common.active')" :checked="$event->is_active" />
                <x-admin.input type="date" name="starts_at" :label="__('events.starts')" :value="$event->starts_at?->format('Y-m-d')" required />
                <x-admin.input type="date" name="ends_at" :label="__('events.ends')" :value="$event->ends_at?->format('Y-m-d')" :hint="__('events.ends_hint')" />
                <x-admin.color :label="__('events.use_color')" :value="$event->color" />
            </div>
        </x-admin.card>
    </x-slot:side>

    <x-slot:after><x-admin.media-library /></x-slot:after>
</x-admin.form-page>
