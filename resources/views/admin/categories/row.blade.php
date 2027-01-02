<td class="w-10 cursor-grab text-neutral-400 max-sm:hidden" title="{{ __('categories.drag') }}">
    <x-admin.icon name="grip" />
</td>
<td>
    <a href="{{ route('admin.categories.edit', $category) }}" @class(['flex items-center gap-2.5 font-bn text-[15px] hover:text-brand', 'font-semibold' => ! $child, 'pl-7' => $child])>
        <span class="size-2.5 shrink-0 rounded-full border border-black/10" style="background: {{ $category->color ?? 'transparent' }}" aria-hidden="true"></span>
        {{ $category->name }}
        @unless ($category->is_active) <x-admin.badge class="sm:hidden">{{ __('categories.hidden') }}</x-admin.badge> @endunless
    </a>
</td>
<td class="text-neutral-500 max-md:hidden">/{{ $category->slug }}</td>
<td class="text-right tabular-nums max-sm:hidden">{{ number_format($category->news_count) }}</td>
<td class="max-sm:hidden"><x-admin.badge :color="$category->is_active ? 'green' : 'gray'">{{ $category->is_active ? __('common.active') : __('categories.hidden') }}</x-admin.badge></td>
<td>
    <x-admin.row-actions :edit="route('admin.categories.edit', $category)" :delete="route('admin.categories.destroy', $category)" :name="$category->name" class="max-sm:[&_.row-edit]:hidden">
        <button type="button" x-on:click="move($el, -1)" class="flex size-[34px] cursor-pointer items-center justify-center rounded-lg text-neutral-500 hover:bg-neutral-100">
            <x-admin.icon name="up" class="size-4!" /><span class="sr-only">{{ __('categories.move_up', ['name' => $category->name]) }}</span>
        </button>
        <button type="button" x-on:click="move($el, 1)" class="flex size-[34px] cursor-pointer items-center justify-center rounded-lg text-neutral-500 hover:bg-neutral-100">
            <x-admin.icon name="down" class="size-4!" /><span class="sr-only">{{ __('categories.move_down', ['name' => $category->name]) }}</span>
        </button>
    </x-admin.row-actions>
</td>
