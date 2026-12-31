<x-admin.layout :title="__('categories.title')" :subtitle="__('categories.intro')">
    <x-slot:actions>
        <x-admin.button variant="secondary" :href="route('admin.tags.index')">{{ __('categories.tags') }}</x-admin.button>
        <x-admin.button :href="route('admin.categories.create')">{{ __('categories.new') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.card flush>
        @if ($categories->isEmpty())
            <x-admin.empty-state icon="folder" :title="__('categories.empty')" />
        @else
            <ul x-data="sortable('{{ route('admin.categories.reorder') }}')" class="divide-y divide-neutral-100">
                @foreach ($categories as $category)
                    <li data-id="{{ $category->id }}" x-bind="item">
                        @include('admin.categories.row', ['category' => $category])

                        @if ($category->children->isNotEmpty())
                            <ul x-data="sortable('{{ route('admin.categories.reorder') }}')" class="divide-y divide-neutral-100 border-t border-neutral-100 pl-8">
                                @foreach ($category->children as $child)
                                    <li data-id="{{ $child->id }}" x-bind="item">
                                        @include('admin.categories.row', ['category' => $child])
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </x-admin.card>
</x-admin.layout>
