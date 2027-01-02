<x-admin.layout :title="__('galleries.title')" :subtitle="__('galleries.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.galleries.create', ['type' => $type->value])">{{ __('galleries.new.'.$type->value) }}</x-admin.button>
    </x-slot:actions>

    @if (count($types) > 1)
        <nav class="tabs mb-4" aria-label="{{ __('galleries.title') }}">
            @foreach ($types as $tab)
                <a href="{{ route('admin.galleries.index', ['type' => $tab->value]) }}" @if ($tab === $type) aria-current="page" @endif class="tab">{{ __('galleries.types.'.$tab->value) }}</a>
            @endforeach
        </nav>
    @endif

    <x-admin.table :items="$galleries" :empty-title="__('galleries.empty')" empty-icon="image">
        <x-slot:head>
            <th>{{ __('galleries.name') }}</th>
            <th class="text-right max-sm:hidden">{{ __('galleries.items') }}</th>
            <th class="max-md:hidden">{{ __('pages.updated') }}</th>
            <th>{{ __('common.status') }}</th>
            <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
        </x-slot:head>
        @foreach ($galleries as $gallery)
            @php $first = $gallery->items[0]['youtube'] ?? null; @endphp
            <tr>
                <td>
                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="flex items-center gap-3 font-bn text-[15px] font-semibold hover:text-brand">
                        @if ($src = $gallery->cover?->url(400) ?? ($first ? \App\Support\YouTube::thumbnail($first) : null))
                            <img src="{{ $src }}" alt="" width="72" height="40" loading="lazy" class="aspect-video w-[72px] shrink-0 rounded-md object-cover max-sm:hidden">
                        @else
                            <span class="aspect-video w-[72px] shrink-0 rounded-md bg-neutral-100 max-sm:hidden"></span>
                        @endif
                        {{ $gallery->title }}
                    </a>
                </td>
                <td class="text-right tabular-nums max-sm:hidden">{{ count($gallery->items) }}</td>
                <td class="whitespace-nowrap text-neutral-600 max-md:hidden">{{ $gallery->updated_at?->format('j M Y') }}</td>
                <td><x-admin.badge :color="$gallery->published_at ? 'green' : 'gray'">{{ __('news.states.'.($gallery->published_at ? 'published' : 'draft')) }}</x-admin.badge></td>
                <td>
                    <x-admin.row-actions :edit="route('admin.galleries.edit', $gallery)"
                        :delete="auth()->user()->can('news.delete') ? route('admin.galleries.destroy', $gallery) : null" :name="$gallery->title" />
                </td>
            </tr>
        @endforeach
    </x-admin.table>
</x-admin.layout>
