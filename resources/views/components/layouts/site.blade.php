@props(['title' => null, 'description' => null, 'current' => null, 'ticker' => true])
<x-layouts.front :title="$title" :description="$description" {{ $attributes }}>
    <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2 focus:text-gray-900 focus:shadow">{{ __('site.skip') }}</a>

    <x-site.header :menu="$menu" :pages="$sitePages" :current="$current" />
    @if ($ticker)
        <x-site.ticker :items="$breaking" />
    @endif

    <main id="content" class="min-h-[50vh]">
        {{ $slot }}
    </main>

    <x-site.footer :menu="$menu" :pages="$sitePages" :event="$activeEvent" />
</x-layouts.front>
