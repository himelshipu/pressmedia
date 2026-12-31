<x-layouts.admin :title="__('preview.title')">
    <main class="mx-auto max-w-2xl px-4 py-10 sm:px-6">
        <h1 class="text-2xl font-semibold">{{ __('preview.title') }}</h1>

        <div x-data="{ text: '' }" class="mt-6 rounded-xl border border-neutral-200 bg-white p-5 shadow-sm">
            <label for="sample" class="block text-sm font-medium text-neutral-700">{{ __('preview.field') }}</label>
            <input id="sample" type="text" x-model="text"
                class="mt-2 block w-full rounded-lg border border-neutral-300 px-3 py-2 focus:border-brand focus:outline-2 focus:outline-brand/30">
            <p class="mt-3 min-h-6 text-sm text-neutral-600" x-text="text"></p>
            <button type="button" x-on:click="text = ''"
                class="mt-4 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white hover:bg-brand-strong">
                {{ __('preview.clear') }}
            </button>
        </div>
    </main>
</x-layouts.admin>
