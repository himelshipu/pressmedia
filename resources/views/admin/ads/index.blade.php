<x-admin.layout :title="__('ads.title')" :subtitle="__('ads.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.ads.create')">{{ __('ads.new') }}</x-admin.button>
    </x-slot:actions>

    <div class="border-t border-neutral-200">
        @forelse ($ads as $ad)
            <a href="{{ route('admin.ads.edit', $ad) }}" class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1 border-b border-neutral-100 py-3 hover:bg-neutral-50">
                <span class="min-w-0 flex-1 max-sm:basis-full">
                    <span class="block truncate font-semibold">{{ $ad->name }}</span>
                    <span class="block truncate text-sm text-neutral-500">{{ $ad->position->label() }} · {{ __('ads.types.'.$ad->type->value) }}</span>
                </span>
                <span class="text-sm text-neutral-500 tabular-nums">{{ $ad->starts_at?->format('j M Y') ?? __('ads.now') }} – {{ $ad->ends_at?->format('j M Y') ?? __('ads.no_end') }}</span>
                <x-admin.badge :color="['running' => 'green', 'upcoming' => 'blue', 'ended' => 'gray', 'off' => 'amber'][$ad->state()]" class="sm:w-24">{{ __('ads.states.'.$ad->state()) }}</x-admin.badge>
            </a>
        @empty
            <x-admin.empty-state icon="megaphone" :title="__('ads.empty')" />
        @endforelse
    </div>

    <div class="mt-4">{{ $ads->links() }}</div>
</x-admin.layout>
