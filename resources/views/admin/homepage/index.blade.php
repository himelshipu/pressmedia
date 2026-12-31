<x-admin.layout :title="__('homepage.title')" :subtitle="__('homepage.intro')">
    <x-slot:actions>
        <form method="GET" action="{{ route('admin.homepage.create') }}" class="flex gap-2">
            <label for="type" class="sr-only">{{ __('homepage.type') }}</label>
            <select id="type" name="type" class="form-control">
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            <x-admin.button class="shrink-0">{{ __('homepage.add') }}</x-admin.button>
        </form>
    </x-slot:actions>

    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <x-admin.card flush>
            @if ($sections->isEmpty())
                <x-admin.empty-state icon="layout" :title="__('homepage.empty')" />
            @else
                <ul x-data="sortable('{{ route('admin.homepage.reorder') }}')" class="divide-y divide-neutral-100">
                    @foreach ($sections as $section)
                        <li data-id="{{ $section->id }}" x-bind="item" class="flex items-center gap-2 px-3 py-2.5 sm:px-4">
                            <span class="cursor-grab text-neutral-400 max-sm:hidden" aria-hidden="true" title="{{ __('categories.drag') }}"><x-admin.icon name="grip" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-medium">{{ $section->heading() }}</p>
                                <p class="truncate text-xs text-neutral-500">{{ $section->type->label() }} · {{ __('homepage.item_count', ['count' => $section->items]) }}</p>
                            </div>
                            @unless ($section->is_active)
                                <x-admin.badge>{{ __('common.inactive') }}</x-admin.badge>
                            @endunless
                            <div class="flex">
                                <button type="button" x-on:click="move($el, -1)" class="rounded p-1.5 text-neutral-500 hover:bg-neutral-100">
                                    <x-admin.icon name="up" class="size-4!" /><span class="sr-only">{{ __('categories.move_up', ['name' => $section->heading()]) }}</span>
                                </button>
                                <button type="button" x-on:click="move($el, 1)" class="rounded p-1.5 text-neutral-500 hover:bg-neutral-100">
                                    <x-admin.icon name="down" class="size-4!" /><span class="sr-only">{{ __('categories.move_down', ['name' => $section->heading()]) }}</span>
                                </button>
                            </div>
                            <x-admin.button variant="ghost" class="px-3! py-1.5!" :href="route('admin.homepage.edit', $section)">{{ __('common.edit') }}</x-admin.button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.card>

        <x-admin.card :title="__('homepage.pins')" flush>
            @forelse ($pins as $pin)
                <div class="flex items-start gap-3 border-b border-neutral-100 px-4 py-3 last:border-0">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('admin.news.edit', $pin->news_id) }}" class="line-clamp-2 text-sm font-medium hover:underline">{{ $pin->news?->title }}</a>
                        <p class="text-xs text-neutral-500">
                            {{ __('homepage.pinned_at', ['section' => $pin->section?->heading(), 'position' => $pin->position]) }}
                            @if ($pin->expires_at) · {{ __('homepage.until', ['time' => $pin->expires_at->format('j M, g:i A')]) }} @endif
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.homepage.unpin', $pin) }}">
                        @csrf @method('DELETE')
                        <button class="text-sm font-medium text-red-700 hover:underline">{{ __('homepage.unpin') }}</button>
                    </form>
                </div>
            @empty
                <p class="px-4 py-6 text-center text-sm text-neutral-500">{{ __('homepage.no_pins') }}</p>
            @endforelse
        </x-admin.card>
    </div>
</x-admin.layout>
