<x-admin.layout :title="$ad->exists ? __('ads.edit') : __('ads.new')">
    <form method="POST" action="{{ $ad->exists ? route('admin.ads.update', $ad) : route('admin.ads.store') }}" class="max-w-2xl space-y-4"
        x-data="{ type: @js(old('type', $ad->type->value)) }">
        @csrf
        @if ($ad->exists) @method('PUT') @endif

        <x-admin.input name="name" :label="__('ads.name')" :value="$ad->name" :hint="__('ads.name_hint')" required maxlength="100" />
        <x-admin.select name="position" :label="__('ads.position')" :options="$positions" :value="$ad->position" />
        <x-admin.select name="type" :label="__('ads.type')" :options="__('ads.types')" :value="$ad->type" x-model="type" />

        <div x-show="type === 'image'" class="space-y-4">
            <x-admin.media-picker name="image_id" :label="__('ads.image')" :media="$image" />
            <x-admin.input type="url" name="link" :label="__('ads.link')" :value="$ad->link" maxlength="500" placeholder="https://" />
        </div>
        <div x-cloak x-show="type === 'adsense'">
            <x-admin.textarea name="code" :label="__('ads.code')" :value="$ad->code" :hint="__('ads.code_hint')" rows="6" class="font-mono" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin.input type="datetime-local" name="starts_at" :label="__('ads.starts')" :value="$ad->starts_at?->format('Y-m-d\TH:i')" :hint="__('ads.starts_hint')" />
            <x-admin.input type="datetime-local" name="ends_at" :label="__('ads.ends')" :value="$ad->ends_at?->format('Y-m-d\TH:i')" :hint="__('ads.ends_hint')" />
        </div>

        <x-admin.checkbox name="is_active" :label="__('common.active')" :checked="$ad->is_active" />

        <div class="flex flex-wrap gap-2 pt-2">
            <x-admin.button>{{ __('common.save') }}</x-admin.button>
            <x-admin.button variant="secondary" :href="route('admin.ads.index')">{{ __('common.cancel') }}</x-admin.button>
        </div>
    </form>

    <x-admin.media-library />

    @if ($ad->exists)
        <x-admin.delete-button :action="route('admin.ads.destroy', $ad)" :name="$ad->name" class="mt-6" />
    @endif
</x-admin.layout>
