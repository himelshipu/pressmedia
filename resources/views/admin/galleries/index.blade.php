<x-admin.layout :title="__('galleries.title')" :subtitle="__('galleries.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.galleries.create', ['type' => $type->value])">{{ __('galleries.new.'.$type->value) }}</x-admin.button>
    </x-slot:actions>

    @if (count($types) > 1)
        <nav class="mb-3 flex gap-1" aria-label="{{ __('galleries.title') }}">
            @foreach ($types as $tab)
                <a href="{{ route('admin.galleries.index', ['type' => $tab->value]) }}" @if ($tab === $type) aria-current="page" @endif
                    @class(['rounded-md px-3 py-2 text-sm font-semibold', 'bg-neutral-900 text-white' => $tab === $type, 'text-neutral-600 hover:bg-neutral-100' => $tab !== $type])>{{ __('galleries.types.'.$tab->value) }}</a>
            @endforeach
        </nav>
    @endif

    <x-admin.card flush>
        @forelse ($galleries as $gallery)
            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="flex items-center gap-3 border-b border-neutral-100 px-4 py-3 last:border-0 hover:bg-neutral-50">
                @php $first = $gallery->items[0]['youtube'] ?? null; @endphp
                @if ($src = $gallery->cover?->url(400) ?? ($first ? \App\Support\YouTube::thumbnail($first) : null))
                    <img src="{{ $src }}" alt="" width="96" height="54" loading="lazy" class="aspect-video w-24 shrink-0 rounded object-cover">
                @else
                    <span class="aspect-video w-24 shrink-0 rounded bg-neutral-100"></span>
                @endif
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold">{{ $gallery->title }}</span>
                    <span class="block text-sm text-neutral-500">{{ trans_choice('galleries.count.'.$gallery->type->value, count($gallery->items)) }}</span>
                </span>
                <x-admin.badge :color="$gallery->published_at ? 'green' : 'gray'">{{ __('news.states.'.($gallery->published_at ? 'published' : 'draft')) }}</x-admin.badge>
            </a>
        @empty
            <x-admin.empty-state icon="image" :title="__('galleries.empty')" />
        @endforelse
    </x-admin.card>

    <div class="mt-4">{{ $galleries->links() }}</div>
</x-admin.layout>
