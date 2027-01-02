<x-admin.layout :title="__('reporters.title')" :subtitle="__('reporters.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.reporters.create')">{{ __('reporters.new') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.table :items="$reporters" :empty-title="__('reporters.empty')" empty-icon="id">
        <x-slot:toolbar><x-admin.search :value="$search" :label="__('reporters.search')" /></x-slot:toolbar>
        <x-slot:head>
            <th>{{ __('reporters.name') }}</th>
            <th class="max-md:hidden">{{ __('reporters.designation') }}</th>
            <th class="text-right max-sm:hidden">{{ __('categories.stories') }}</th>
            <th>{{ __('common.status') }}</th>
            <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
        </x-slot:head>
        @foreach ($reporters as $reporter)
            <tr>
                <td>
                    <a href="{{ route('admin.reporters.edit', $reporter) }}" class="flex items-center gap-3 font-bn text-[15px] font-semibold hover:text-brand">
                        <x-admin.avatar :src="$reporter->photoUrl()" :name="$reporter->name" class="size-9!" />
                        {{ $reporter->name }}
                    </a>
                </td>
                <td class="font-bn text-neutral-600 max-md:hidden">{{ $reporter->designation ?: '—' }}</td>
                <td class="text-right tabular-nums max-sm:hidden">{{ number_format($reporter->news_count) }}</td>
                <td><x-admin.badge :color="$reporter->is_active ? 'green' : 'gray'">{{ $reporter->is_active ? __('common.active') : __('common.inactive') }}</x-admin.badge></td>
                <td><x-admin.row-actions :edit="route('admin.reporters.edit', $reporter)" :delete="route('admin.reporters.destroy', $reporter)" :name="$reporter->name" /></td>
            </tr>
        @endforeach
    </x-admin.table>
</x-admin.layout>
