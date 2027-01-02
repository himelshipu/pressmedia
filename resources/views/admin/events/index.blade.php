<x-admin.layout :title="__('events.title')" :subtitle="__('events.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.events.create')">{{ __('events.new') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.table :items="$events" :empty-title="__('events.empty')" empty-icon="calendar">
        <x-slot:head>
            <th>{{ __('common.name') }}</th>
            <th class="max-md:hidden">{{ __('events.starts') }}</th>
            <th class="max-md:hidden">{{ __('events.ends') }}</th>
            <th class="text-right max-sm:hidden">{{ __('categories.stories') }}</th>
            <th>{{ __('common.status') }}</th>
            <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
        </x-slot:head>
        @foreach ($events as $event)
            <tr>
                <td><a href="{{ route('admin.events.edit', $event) }}" class="font-bn text-[15px] font-semibold hover:text-brand">{{ $event->name }}</a></td>
                <td class="whitespace-nowrap text-neutral-600 max-md:hidden">{{ $event->starts_at->format('j M Y') }}</td>
                <td class="whitespace-nowrap text-neutral-600 max-md:hidden">{{ $event->ends_at?->format('j M Y') ?? __('events.open_ended') }}</td>
                <td class="text-right tabular-nums max-sm:hidden">{{ number_format($event->news_count) }}</td>
                <td><x-admin.badge :color="['ongoing' => 'green', 'upcoming' => 'blue', 'ended' => 'gray', 'off' => 'amber'][$event->state()]">{{ __('events.states.'.$event->state()) }}</x-admin.badge></td>
                <td><x-admin.row-actions :edit="route('admin.events.edit', $event)" :delete="route('admin.events.destroy', $event)" :name="$event->name" /></td>
            </tr>
        @endforeach
    </x-admin.table>
</x-admin.layout>
