<x-admin.layout :title="__('admin.dashboard.title')" :subtitle="__('admin.dashboard.welcome', ['name' => auth()->user()->name])">
    <x-admin.card flush>
        <x-admin.empty-state icon="news" :title="__('admin.dashboard.empty_title')" :text="__('admin.dashboard.empty_text')" />
    </x-admin.card>
</x-admin.layout>
