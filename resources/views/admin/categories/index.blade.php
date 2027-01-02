<x-admin.layout :title="__('categories.title')" :subtitle="__('categories.intro')">
    <x-slot:actions>
        <x-admin.button variant="secondary" :href="route('admin.tags.index')">{{ __('categories.tags') }}</x-admin.button>
        <x-admin.button :href="route('admin.categories.create')">{{ __('categories.new') }}</x-admin.button>
    </x-slot:actions>

    {{-- One tbody per top category, so that it is dragged with its sub-categories. --}}
    <div class="card overflow-x-auto">
        @if ($categories->isEmpty())
            <x-admin.empty-state icon="folder" :title="__('categories.empty')" />
        @else
            <table class="tbl" x-data="sortable('{{ route('admin.categories.reorder') }}')">
                <thead>
                    <tr>
                        <th class="w-10 max-sm:hidden"><span class="sr-only">{{ __('categories.drag') }}</span></th>
                        <th>{{ __('common.name') }}</th>
                        <th class="max-md:hidden">{{ __('categories.url') }}</th>
                        <th class="text-right max-sm:hidden">{{ __('categories.stories') }}</th>
                        <th class="max-sm:hidden">{{ __('common.status') }}</th>
                        <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
                    </tr>
                </thead>
                @foreach ($categories as $category)
                    <tbody data-id="{{ $category->id }}" x-bind="item">
                        <tr>
                            @include('admin.categories.row', ['category' => $category, 'child' => false])
                        </tr>
                        @foreach ($category->children as $sub)
                            <tr data-id="{{ $sub->id }}" x-bind="item">
                                @include('admin.categories.row', ['category' => $sub, 'child' => true])
                            </tr>
                        @endforeach
                    </tbody>
                @endforeach
            </table>
        @endif
    </div>
</x-admin.layout>
