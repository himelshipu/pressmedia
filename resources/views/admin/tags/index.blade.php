<x-admin.layout :title="__('categories.tags')">
    <x-slot:actions>
        <x-admin.button variant="secondary" :href="route('admin.categories.index')">{{ __('categories.title') }}</x-admin.button>
    </x-slot:actions>

    <div class="max-w-2xl space-y-4">
        <form method="POST" action="{{ route('admin.tags.store') }}" class="flex items-end gap-2">
            @csrf
            <div class="flex-1"><x-admin.input name="name" :label="__('categories.new_tag')" maxlength="100" required /></div>
            <x-admin.button>{{ __('common.add') }}</x-admin.button>
        </form>

        <form method="GET" role="search">
            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="{{ __('categories.search_tags') }}" aria-label="{{ __('categories.search_tags') }}">
        </form>

        <x-admin.card flush>
            @forelse ($tags as $tag)
                <div class="flex items-center gap-2 border-b border-neutral-100 px-4 py-2 last:border-0">
                    <form method="POST" action="{{ route('admin.tags.update', $tag) }}" class="flex flex-1 items-center gap-2">
                        @csrf @method('PUT')
                        <input name="name" value="{{ $tag->name }}" maxlength="100" required aria-label="{{ __('categories.name') }}"
                            class="min-w-0 flex-1 rounded-lg border border-transparent px-2 py-1.5 text-sm hover:border-neutral-300 focus:border-brand">
                        <x-admin.button variant="ghost" class="px-3! py-1.5!">{{ __('common.save') }}</x-admin.button>
                    </form>
                    <x-admin.delete-button :action="route('admin.tags.destroy', $tag)" :name="$tag->name" :id="'delete-tag-'.$tag->id" />
                </div>
            @empty
                <x-admin.empty-state icon="folder" :title="__('categories.no_tags')" />
            @endforelse
        </x-admin.card>

        {{ $tags->links() }}
    </div>
</x-admin.layout>
