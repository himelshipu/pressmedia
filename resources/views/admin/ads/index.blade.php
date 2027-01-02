<x-admin.layout :title="__('ads.title')" :subtitle="__('ads.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.ads.create')">{{ __('ads.new') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.card flush class="overflow-hidden">
        @forelse ($ads as $ad)
            <a href="{{ route('admin.ads.edit', $ad) }}" class="list-row flex-wrap gap-x-6">
                <span class="min-w-0 flex-1 max-sm:basis-full">
                    <span class="block truncate font-semibold">{{ $ad->name }}</span>
                    <span class="block truncate text-xs text-neutral-500">{{ $ad->position->label() }} · {{ __('ads.types.'.$ad->type->value) }}</span>
                </span>
                <span class="text-[13px] text-neutral-500 tabular-nums">{{ $ad->starts_at?->format('j M Y') ?? __('ads.now') }} – {{ $ad->ends_at?->format('j M Y') ?? __('ads.no_end') }}</span>
                <x-admin.badge :color="['running' => 'green', 'upcoming' => 'blue', 'ended' => 'gray', 'off' => 'amber'][$ad->state()]">{{ __('ads.states.'.$ad->state()) }}</x-admin.badge>
            </a>
        @empty
            <x-admin.empty-state icon="megaphone" :title="__('ads.empty')" />
        @endforelse
    </x-admin.card>

    <div class="mt-4">{{ $ads->links() }}</div>
</x-admin.layout>
