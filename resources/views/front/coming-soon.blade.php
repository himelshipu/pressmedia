<x-layouts.front class="flex flex-col">
    <div class="h-1 bg-brand"></div>

    <main class="flex flex-1 items-center justify-center px-6 py-16 text-center">
        <div class="max-w-md">
            <p class="font-serif text-4xl font-bold tracking-tight sm:text-5xl">{{ site_name() }}</p>
            <div class="mx-auto my-6 h-px w-16 bg-[var(--line)]"></div>
            <h1 class="text-xl font-semibold">{{ __('site.coming_soon.title') }}</h1>
            <p class="mt-3 leading-8 muted">{{ __('site.coming_soon.text') }}</p>
        </div>
    </main>
</x-layouts.front>
