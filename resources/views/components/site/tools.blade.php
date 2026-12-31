{{-- Text size and dark mode, as the two pills of the top bar. --}}
<span class="pill" x-data>
    <button type="button" x-on:click="$store.reader.resize(-1)" aria-label="{{ __('site.smaller_text') }}">{{ __('site.small_letter') }}</button>
    <button type="button" x-on:click="$store.reader.resize(1)" aria-label="{{ __('site.larger_text') }}">{{ __('site.large_letter') }}</button>
</span>
<span class="pill" x-data>
    <button type="button" x-on:click="$store.reader.toggleTheme()" x-bind:aria-pressed="$store.reader.dark">
        <span class="dark:hidden">◐ {{ __('site.dark') }}</span>
        <span class="hidden dark:inline">◐ {{ __('site.light') }}</span>
    </button>
</span>
