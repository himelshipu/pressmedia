<x-admin.layout :title="__('categories.tags')">
    <x-slot:actions>
        <x-admin.button variant="secondary" :href="route('admin.categories.index')">{{ __('categories.title') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.table :items="$tags" :empty-title="__('categories.no_tags')" empty-icon="folder">
        <x-slot:toolbar>
            <x-admin.search :value="$search" :label="__('categories.search_tags')" />
            <form method="POST" action="{{ route('admin.tags.store') }}" class="flex w-full gap-2 sm:ml-auto sm:w-auto">
                @csrf
                <input name="name" maxlength="100" required value="{{ old('name') }}" placeholder="{{ __('categories.new_tag') }}" aria-label="{{ __('categories.new_tag') }}" class="form-control min-w-0 flex-1 sm:w-64">
                <x-admin.button class="h-10!">{{ __('common.add') }}</x-admin.button>
            </form>
            @error('name') <p class="w-full text-sm text-red-600">{{ $message }}</p> @enderror
        </x-slot:toolbar>
        <x-slot:head>
            <th>{{ __('categories.name') }}</th>
            <th class="text-right max-sm:hidden">{{ __('categories.stories') }}</th>
            <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
        </x-slot:head>
        @foreach ($tags as $tag)
            <tr>
                <td>
                    <form method="POST" action="{{ route('admin.tags.update', $tag) }}" class="flex max-w-xl items-center gap-2" x-data="{ changed: false }" x-on:input="changed = true">
                        @csrf @method('PUT')
                        <input name="name" value="{{ $tag->name }}" maxlength="100" required aria-label="{{ __('categories.name') }}"
                            class="min-w-0 flex-1 rounded-lg border border-transparent bg-transparent px-2 py-1.5 font-bn text-[15px] hover:border-neutral-200 focus:border-brand focus:bg-white">
                        <button x-cloak x-show="changed" class="btn btn-secondary btn-sm">{{ __('common.save') }}</button>
                    </form>
                </td>
                <td class="text-right tabular-nums max-sm:hidden">{{ number_format($tag->news_count) }}</td>
                <td><x-admin.row-actions :delete="route('admin.tags.destroy', $tag)" :name="$tag->name" /></td>
            </tr>
        @endforeach
    </x-admin.table>
</x-admin.layout>
