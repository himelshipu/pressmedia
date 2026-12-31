<x-admin.layout :title="__('pages.title')" :subtitle="__('pages.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.pages.create')">{{ __('pages.new') }}</x-admin.button>
    </x-slot:actions>

    <x-admin.card flush>
        @forelse ($pages as $page)
            <a href="{{ route('admin.pages.edit', $page) }}" class="flex items-center justify-between gap-3 border-b border-neutral-100 px-4 py-3 last:border-0 hover:bg-neutral-50">
                <span class="min-w-0">
                    <span class="block truncate font-semibold">{{ $page->title }}</span>
                    <span class="block truncate text-sm text-neutral-500">/page/{{ $page->slug }}</span>
                </span>
            </a>
        @empty
            <x-admin.empty-state icon="news" :title="__('pages.empty')" />
        @endforelse
    </x-admin.card>

    <div class="mt-4">{{ $pages->links() }}</div>
</x-admin.layout>
