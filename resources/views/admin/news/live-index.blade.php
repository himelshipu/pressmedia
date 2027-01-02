{{-- The stories that are running as live pages. --}}
<x-admin.layout :title="__('live.title')" :subtitle="__('live.intro')">
    <x-admin.card flush>
        @forelse ($stories as $story)
            <a href="{{ route('admin.news.live', $story) }}" class="list-row">
                <span class="size-2 shrink-0 rounded-full bg-alert" aria-hidden="true"></span>
                <span class="min-w-0 flex-1">
                    <span class="block font-bn text-[15px] font-semibold">{{ $story->title }}</span>
                    <span class="block text-xs text-neutral-500">{{ trans_choice('live.updates', $story->live_updates_count) }}</span>
                </span>
                <x-admin.icon name="next" class="text-neutral-500" />
            </a>
        @empty
            <x-admin.empty-state icon="live" :title="__('live.none')" :text="__('live.none_hint')" />
        @endforelse
    </x-admin.card>
</x-admin.layout>
