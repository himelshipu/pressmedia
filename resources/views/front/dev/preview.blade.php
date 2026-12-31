<x-layouts.front :title="__('preview.title')">
    <div x-data="{ dark: false }" x-effect="document.documentElement.classList.toggle('dark', dark)">
        <div class="h-1 bg-brand"></div>

        <main class="mx-auto max-w-[700px] px-4 py-10 sm:px-6">
            <button type="button" x-on:click="dark = ! dark" x-bind:aria-pressed="dark"
                class="rounded-full border border-neutral-300 px-4 py-2 text-sm font-medium hover:border-brand dark:border-neutral-700">
                {{ __('preview.toggle_theme') }}
            </button>

            <p class="mt-10 text-sm font-semibold text-brand dark:text-sky-400">{{ __('preview.shoulder') }}</p>
            <h1 class="mt-2 font-serif text-3xl font-bold leading-snug sm:text-4xl sm:leading-snug">{{ __('preview.headline') }}</h1>
            <p class="mt-3 text-lg text-neutral-600 dark:text-neutral-400">{{ __('preview.sub_title') }}</p>

            <div class="mt-8 space-y-5 border-t border-neutral-200 pt-8 text-lg leading-[1.8] dark:border-neutral-800 sm:text-[1.1875rem]">
                <p>{{ __('preview.body') }}</p>
                <p>{{ __('preview.conjuncts') }}</p>
                <p class="font-serif font-semibold">{{ __('preview.conjuncts') }}</p>
                <p>{{ __('preview.digits') }}</p>
            </div>
        </main>
    </div>
</x-layouts.front>
