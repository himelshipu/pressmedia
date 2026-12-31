<x-admin.layout :title="__('events.title')" :subtitle="__('events.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.events.create')">{{ __('events.new') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.card flush>
        @forelse ($events as $event)
            <a href="{{ route('admin.events.edit', $event) }}" class="flex flex-wrap items-center justify-between gap-2 border-b border-neutral-100 px-4 py-3 last:border-0 hover:bg-neutral-50">
                <span class="min-w-0">
                    <span class="block font-semibold">{{ $event->name }}</span>
                    <span class="block text-sm text-neutral-500">{{ $event->starts_at->format('j M Y') }} – {{ $event->ends_at?->format('j M Y') ?? __('events.open_ended') }}</span>
                </span>
                <x-admin.badge :color="['ongoing' => 'green', 'upcoming' => 'blue', 'ended' => 'gray', 'off' => 'amber'][$event->state()]">{{ __('events.states.'.$event->state()) }}</x-admin.badge>
            </a>
        @empty
            <x-admin.empty-state icon="calendar" :title="__('events.empty')" />
        @endforelse
    </x-admin.card>

    <div class="mt-4">{{ $events->links() }}</div>
</x-admin.layout>
