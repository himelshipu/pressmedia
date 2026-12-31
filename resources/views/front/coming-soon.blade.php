<x-layouts.front class="flex flex-col">
    <div class="h-1 bg-brand"></div>

    <main class="flex flex-1 items-center justify-center px-6 py-16 text-center">
        <div class="max-w-md">
            <p class="font-serif text-4xl font-bold tracking-tight sm:text-5xl">{{ config('app.name') }}</p>
            <div class="mx-auto my-6 h-px w-16 bg-neutral-300 dark:bg-neutral-700"></div>
            <h1 class="text-xl font-semibold">{{ __('site.coming_soon.title') }}</h1>
            <p class="mt-3 leading-8 text-neutral-600 dark:text-neutral-400">{{ __('site.coming_soon.text') }}</p>
        </div>
    </main>
</x-layouts.front>
