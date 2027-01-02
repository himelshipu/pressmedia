{{-- Alerts, text size and dark mode, as the pills of the top bar. --}}
@if (\App\Support\Push\Push::ready())
    <span class="pill" x-data="pushAlerts(@js(config('webpush.vapid.public_key')), @js(route('push.store', [], false)))" x-show="supported" x-cloak>
        <button type="button" x-on:click="toggle()" x-bind:disabled="busy" x-bind:aria-pressed="on">
            <span x-show="!on && !blocked">🔔 {{ __('site.alerts_on') }}</span>
            <span x-show="on">🔕 {{ __('site.alerts_off') }}</span>
            <span x-show="blocked">🔔 {{ __('site.alerts_blocked') }}</span>
        </button>
    </span>
@endif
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
