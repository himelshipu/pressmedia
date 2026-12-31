<x-layouts.front :title="__('errors.404.title')" class="flex flex-col">
    <div class="h-1 bg-brand"></div>
    <main class="flex flex-1 items-center justify-center px-6 py-16 text-center">
        <div class="max-w-md">
            <p class="font-serif text-7xl font-bold text-brand-ink">{{ app()->getLocale() === 'bn' ? \App\Support\BanglaDate::digits(404) : '404' }}</p>
            <h1 class="mt-4 text-2xl font-semibold">{{ __('errors.404.title') }}</h1>
            <p class="mt-3 leading-8 muted">{{ __('errors.404.text') }}</p>
            <a href="{{ url('/') }}" class="btn mt-6">{{ __('errors.home') }}</a>
        </div>
    </main>
</x-layouts.front>
