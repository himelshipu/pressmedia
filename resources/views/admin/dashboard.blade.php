<x-admin.layout :title="__('admin.dashboard.title')" :subtitle="__('admin.dashboard.welcome', ['name' => auth()->user()->name])">
    @can('create', \App\Models\News::class)
        <x-slot:actions>
            <x-admin.button :href="route('admin.news.create')" class="px-6! py-3! text-base!">+ {{ __('news.new') }}</x-admin.button>
        </x-slot:actions>
    @endcan

    <x-admin.card flush>
        <x-admin.empty-state icon="news" :title="__('admin.dashboard.empty_title')" :text="__('admin.dashboard.empty_text')" />
    </x-admin.card>
</x-admin.layout>
