{{-- Text size and dark mode. --}}
<div {{ $attributes->class('flex items-center gap-2') }} x-data>
    <span class="flex items-center overflow-hidden rounded-full border border-neutral-200 dark:border-neutral-700">
        <button type="button" x-on:click="$store.reader.resize(-1)" class="px-2.5 py-0.5 hover:bg-neutral-100 dark:hover:bg-neutral-800" aria-label="{{ __('site.smaller_text') }}">অ−</button>
        <button type="button" x-on:click="$store.reader.resize(1)" class="px-2.5 py-0.5 hover:bg-neutral-100 dark:hover:bg-neutral-800" aria-label="{{ __('site.larger_text') }}">অ+</button>
    </span>
    <button type="button" x-on:click="$store.reader.toggleTheme()" x-bind:aria-pressed="$store.reader.dark"
        class="rounded-full border border-neutral-200 px-3 py-0.5 hover:bg-neutral-100 dark:border-neutral-700 dark:hover:bg-neutral-800">
        <span class="dark:hidden">◐ {{ __('site.dark') }}</span>
        <span class="hidden dark:inline">◐ {{ __('site.light') }}</span>
    </button>
</div>
