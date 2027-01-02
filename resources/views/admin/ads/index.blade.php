<x-admin.layout :title="__('ads.title')" :subtitle="__('ads.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.ads.create')">{{ __('ads.new') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.table :items="$ads" :empty-title="__('ads.empty')" empty-icon="megaphone">
        <x-slot:head>
            <th>{{ __('common.name') }}</th>
            <th class="max-md:hidden">{{ __('ads.position') }}</th>
            <th class="max-lg:hidden">{{ __('ads.type') }}</th>
            <th class="max-lg:hidden">{{ __('ads.runs') }}</th>
            <th>{{ __('common.status') }}</th>
            <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
        </x-slot:head>
        @foreach ($ads as $ad)
            <tr>
                <td><a href="{{ route('admin.ads.edit', $ad) }}" class="font-semibold hover:text-brand">{{ $ad->name }}</a></td>
                <td class="text-neutral-600 max-md:hidden">{{ $ad->position->label() }}</td>
                <td class="text-neutral-600 max-lg:hidden">{{ __('ads.types.'.$ad->type->value) }}</td>
                <td class="whitespace-nowrap text-neutral-600 tabular-nums max-lg:hidden">{{ $ad->starts_at?->format('j M Y') ?? __('ads.now') }} – {{ $ad->ends_at?->format('j M Y') ?? __('ads.no_end') }}</td>
                <td><x-admin.badge :color="['running' => 'green', 'upcoming' => 'blue', 'ended' => 'gray', 'off' => 'amber'][$ad->state()]">{{ __('ads.states.'.$ad->state()) }}</x-admin.badge></td>
                <td><x-admin.row-actions :edit="route('admin.ads.edit', $ad)" :delete="route('admin.ads.destroy', $ad)" :name="$ad->name" /></td>
            </tr>
        @endforeach
    </x-admin.table>
</x-admin.layout>
