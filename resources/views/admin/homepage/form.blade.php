<x-admin.layout :title="$section->type->label()" :subtitle="__('homepage.help.'.$section->type->value)">
    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ $section->exists ? route('admin.homepage.update', $section) : route('admin.homepage.store') }}" class="space-y-4">
            @csrf
            @if ($section->exists) @method('PUT') @else <input type="hidden" name="type" value="{{ $section->type->value }}"> @endif

            @error('type') <x-admin.alert type="error">{{ $message }}</x-admin.alert> @enderror

            @if ($section->type === \App\Enums\SectionType::Category)
                <x-admin.select name="category_id" :label="__('news.category')" :options="$categories" :value="$section->category_id" :placeholder="__('news.choose_category')" required />
            @elseif ($section->type === \App\Enums\SectionType::Event)
                <x-admin.select name="event_id" :label="__('news.event')" :options="$events" :value="$section->event_id" :placeholder="__('news.no_event')" required />
            @endif

            <x-admin.input name="title" :label="__('homepage.heading')" :value="$section->title" :hint="__('homepage.heading_hint')" maxlength="100" data-bijoy />
            <x-admin.input type="number" name="items" :label="__('homepage.items')" :value="$section->items"
                min="{{ \App\Models\HomeSection::MIN_ITEMS }}" max="{{ \App\Models\HomeSection::MAX_ITEMS }}" required />
            @if ($styles !== [])
                <x-admin.select name="style" :label="$section->type === \App\Enums\SectionType::MostRead ? __('homepage.period') : __('homepage.style')" :options="$styles" :value="$section->style" />
            @endif
            <x-admin.checkbox name="is_active" :label="__('common.active')" :checked="$section->is_active" />

            <div class="flex flex-wrap gap-2 pt-2">
                <x-admin.button>{{ __('common.save') }}</x-admin.button>
                <x-admin.button variant="secondary" :href="route('admin.homepage.index')">{{ __('common.cancel') }}</x-admin.button>
            </div>
        </form>
    </x-admin.card>

    @if ($section->exists)
        <x-admin.delete-button :action="route('admin.homepage.destroy', $section)" :name="$section->heading()" class="mt-4" />
    @endif
</x-admin.layout>
