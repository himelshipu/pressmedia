<x-admin.form-page :title="$ad->exists ? __('ads.edit') : __('ads.new')"
    :action="$ad->exists ? route('admin.ads.update', $ad) : route('admin.ads.store')"
    :method="$ad->exists ? 'PUT' : 'POST'" :back="route('admin.ads.index')" :back-label="__('ads.title')"
    :delete="$ad->exists ? route('admin.ads.destroy', $ad) : null" :name="$ad->name"
    x-data="{ type: {{ \Illuminate\Support\Js::from(old('type', $ad->type->value)) }} }">
    <x-admin.card :title="__('common.details')">
        <div class="space-y-4">
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.input name="name" :label="__('ads.name')" :value="$ad->name" :hint="__('ads.name_hint')" required maxlength="100" />
                <x-admin.select name="type" :label="__('ads.type')" :options="__('ads.types')" :value="$ad->type" x-model="type" />
            </div>
            <div x-show="type === 'image'" class="space-y-4">
                <x-admin.media-picker name="image_id" :label="__('ads.image')" :media="$image" />
                <x-admin.input type="url" name="link" :label="__('ads.link')" :value="$ad->link" maxlength="500" placeholder="https://" />
            </div>
            <div x-cloak x-show="type === 'adsense'">
                <x-admin.textarea name="code" :label="__('ads.code')" :value="$ad->code" :hint="__('ads.code_hint')" rows="8" class="font-mono" />
            </div>
        </div>
    </x-admin.card>

    <x-slot:side>
        <x-admin.card :title="__('common.settings')">
            <div class="space-y-5">
                <x-admin.checkbox name="is_active" :label="__('common.active')" :checked="$ad->is_active" />
                <x-admin.select name="position" :label="__('ads.position')" :options="$positions" :value="$ad->position" />
                <x-admin.input type="datetime-local" name="starts_at" :label="__('ads.starts')" :value="$ad->starts_at?->format('Y-m-d\TH:i')" :hint="__('ads.starts_hint')" />
                <x-admin.input type="datetime-local" name="ends_at" :label="__('ads.ends')" :value="$ad->ends_at?->format('Y-m-d\TH:i')" :hint="__('ads.ends_hint')" />
            </div>
        </x-admin.card>
    </x-slot:side>

    <x-slot:after><x-admin.media-library /></x-slot:after>
</x-admin.form-page>
