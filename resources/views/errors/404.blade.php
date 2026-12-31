<x-layouts.front :title="__('errors.404.title')" class="flex flex-col">
    <div class="h-1 bg-brand"></div>
    <main class="flex flex-1 items-center justify-center px-6 py-16 text-center">
        <div class="max-w-md">
            <p class="font-serif text-7xl font-bold text-brand-ink">{{ app()->getLocale() === 'bn' ? \App\Support\BanglaDate::digits(404) : '404' }}</p>
            <h1 class="mt-4 text-2xl font-semibold">{{ __('errors.404.title') }}</h1>
            <p class="mt-3 leading-8 text-neutral-600 dark:text-neutral-400">{{ __('errors.404.text') }}</p>
            <a href="{{ url('/') }}" class="mt-6 inline-block rounded-md bg-brand px-5 py-2.5 font-semibold text-white">{{ __('errors.home') }}</a>
        </div>
    </main>
</x-layouts.front>
