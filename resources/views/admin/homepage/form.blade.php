<x-admin.form-page :title="$section->type->label()"
    :action="$section->exists ? route('admin.homepage.update', $section) : route('admin.homepage.store')"
    :method="$section->exists ? 'PUT' : 'POST'" :back="route('admin.homepage.index')" :back-label="__('common.back')"
    :delete="$section->exists ? route('admin.homepage.destroy', $section) : null" :name="$section->heading()">
    @unless ($section->exists) <input type="hidden" name="type" value="{{ $section->type->value }}"> @endunless

    <x-admin.card :title="__('common.details')">
        <p class="mb-4 text-neutral-500">{{ __('homepage.help.'.$section->type->value) }}</p>
        <div class="grid gap-4 md:grid-cols-2">
            @if ($section->type === \App\Enums\SectionType::Category)
                <x-admin.select name="category_id" :label="__('news.category')" :options="$categories" :value="$section->category_id" :placeholder="__('news.choose_category')" required />
            @elseif ($section->type === \App\Enums\SectionType::Event)
                <x-admin.select name="event_id" :label="__('news.event')" :options="$events" :value="$section->event_id" :placeholder="__('news.no_event')" required />
            @endif
            <x-admin.input name="title" :label="__('homepage.heading')" :value="$section->title" :hint="__('homepage.heading_hint')" maxlength="100" data-bijoy />
        </div>
    </x-admin.card>

    <x-slot:side>
        <x-admin.card :title="__('common.settings')">
            <div class="space-y-5">
                <x-admin.checkbox name="is_active" :label="__('common.active')" :checked="$section->is_active" />
                <x-admin.input type="number" name="items" :label="__('homepage.items')" :value="$section->items"
                    min="{{ \App\Models\HomeSection::MIN_ITEMS }}" max="{{ \App\Models\HomeSection::MAX_ITEMS }}" required />
                @if ($styles !== [])
                    <x-admin.select name="style" :label="$section->type === \App\Enums\SectionType::MostRead ? __('homepage.period') : __('homepage.style')" :options="$styles" :value="$section->style" />
                @endif
            </div>
        </x-admin.card>
    </x-slot:side>
</x-admin.form-page>
