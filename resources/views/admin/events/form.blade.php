<x-admin.layout :title="$event->exists ? __('events.edit') : __('events.new')">
    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="space-y-4">
            @csrf
            @if ($event->exists) @method('PUT') @endif

            <x-admin.input name="name" :label="__('events.name')" :value="$event->name" required maxlength="150" data-bijoy />
            <x-admin.input name="slug" :label="__('events.slug')" :value="$event->slug" :hint="__('events.slug_hint')" required maxlength="150" />
            <x-admin.textarea name="description" :label="__('events.description')" :value="$event->description" rows="3" maxlength="1000" data-bijoy />
            <x-admin.media-picker name="banner_id" :label="__('events.banner')" :media="$banner" />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input type="date" name="starts_at" :label="__('events.starts')" :value="$event->starts_at?->format('Y-m-d')" required />
                <x-admin.input type="date" name="ends_at" :label="__('events.ends')" :value="$event->ends_at?->format('Y-m-d')" :hint="__('events.ends_hint')" />
            </div>

            <div x-data="{ use: @js((bool) old('color', $event->color)), color: @js(old('color', $event->color) ?? '#0b4f6c') }">
                <label class="flex items-center gap-2.5 text-sm text-neutral-700">
                    <input type="checkbox" x-model="use" class="size-4 accent-brand">
                    {{ __('events.use_color') }}
                </label>
                <input type="color" name="color" x-model="color" x-show="use" x-bind:disabled="! use" aria-label="{{ __('categories.color') }}"
                    class="mt-2 h-10 w-20 cursor-pointer rounded-lg border border-neutral-300 bg-white p-1">
            </div>

            <x-admin.checkbox name="is_active" :label="__('common.active')" :checked="$event->is_active" />

            <div class="flex flex-wrap gap-2 pt-2">
                <x-admin.button>{{ __('common.save') }}</x-admin.button>
                <x-admin.button variant="secondary" :href="route('admin.events.index')">{{ __('common.cancel') }}</x-admin.button>
            </div>
        </form>
    </x-admin.card>

    <x-admin.media-library />

    @if ($event->exists)
        <x-admin.delete-button :action="route('admin.events.destroy', $event)" :name="$event->name" class="mt-4" />
    @endif
</x-admin.layout>
