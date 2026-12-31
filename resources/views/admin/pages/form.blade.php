<x-admin.layout :title="$page->exists ? __('pages.edit') : __('pages.new')">
    @if ($errors->any())
        <x-admin.alert type="error" class="mb-4 max-w-3xl">{{ $errors->first() }}</x-admin.alert>
    @endif

    <form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" class="max-w-3xl space-y-4">
        @csrf
        @if ($page->exists) @method('PUT') @endif

        <x-admin.input name="title" :label="__('pages.name')" :value="$page->title" required maxlength="150" data-bijoy />
        <x-admin.input name="slug" :label="__('pages.slug')" :value="$page->slug" :hint="__('pages.slug_hint')" required maxlength="150" />
        <x-admin.editor name="body" :label="__('pages.body')" :value="$page->body" />
        <p class="text-sm text-neutral-500">{{ __('pages.empty_hint') }}</p>

        <div class="flex flex-wrap gap-2">
            <x-admin.button>{{ __('common.save') }}</x-admin.button>
            <x-admin.button variant="secondary" :href="route('admin.pages.index')">{{ __('common.cancel') }}</x-admin.button>
        </div>
    </form>

    <x-admin.media-library />

    @if ($page->exists)
        <x-admin.delete-button :action="route('admin.pages.destroy', $page)" :name="$page->title" class="mt-4" />
    @endif
</x-admin.layout>
