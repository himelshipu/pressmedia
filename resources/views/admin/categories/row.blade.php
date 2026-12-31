<div class="flex items-center gap-2 px-3 py-2.5 sm:px-4">
    <span class="cursor-grab text-neutral-400 max-sm:hidden" aria-hidden="true" title="{{ __('categories.drag') }}">
        <x-admin.icon name="grip" />
    </span>
    <span class="size-3 shrink-0 rounded-full border border-black/10" style="background: {{ $category->color ?? 'transparent' }}" aria-hidden="true"></span>

    <div class="min-w-0 flex-1">
        <p class="truncate font-medium">{{ $category->name }}</p>
        <p class="truncate text-xs text-neutral-500">/{{ $category->slug }}</p>
    </div>

    @unless ($category->is_active)
        <x-admin.badge>{{ __('categories.hidden') }}</x-admin.badge>
    @endunless

    <div class="flex">
        <button type="button" x-on:click="move($el, -1)" class="rounded p-1.5 text-neutral-500 hover:bg-neutral-100">
            <x-admin.icon name="up" class="size-4!" /><span class="sr-only">{{ __('categories.move_up', ['name' => $category->name]) }}</span>
        </button>
        <button type="button" x-on:click="move($el, 1)" class="rounded p-1.5 text-neutral-500 hover:bg-neutral-100">
            <x-admin.icon name="down" class="size-4!" /><span class="sr-only">{{ __('categories.move_down', ['name' => $category->name]) }}</span>
        </button>
    </div>

    <x-admin.button variant="ghost" class="px-3! py-1.5!" :href="route('admin.categories.edit', $category)">{{ __('common.edit') }}</x-admin.button>
</div>
