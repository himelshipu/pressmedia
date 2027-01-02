<x-admin.layout :title="__('pages.title')" :subtitle="__('pages.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.pages.create')">{{ __('pages.new') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.table :items="$pages" :empty-title="__('pages.empty')" empty-icon="page">
        <x-slot:head>
            <th>{{ __('pages.name') }}</th>
            <th class="max-sm:hidden">{{ __('categories.url') }}</th>
            <th class="max-md:hidden">{{ __('pages.updated') }}</th>
            <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
        </x-slot:head>
        @foreach ($pages as $page)
            <tr>
                <td><a href="{{ route('admin.pages.edit', $page) }}" class="font-bn text-[15px] font-semibold hover:text-brand">{{ $page->title }}</a></td>
                <td class="text-neutral-500 max-sm:hidden">/page/{{ $page->slug }}</td>
                <td class="whitespace-nowrap text-neutral-600 max-md:hidden">{{ $page->updated_at?->format('j M Y') }}</td>
                <td><x-admin.row-actions :edit="route('admin.pages.edit', $page)" :delete="route('admin.pages.destroy', $page)" :name="$page->title" /></td>
            </tr>
        @endforeach
    </x-admin.table>
</x-admin.layout>
