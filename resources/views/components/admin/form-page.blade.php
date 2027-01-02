{{--
    A create or edit page: a bar that stays on top with the buttons, the main
    fields on the left and the settings on the right, across the whole width.
--}}
@props(['title', 'action', 'method' => 'POST', 'back', 'backLabel', 'delete' => null, 'name' => '', 'saveLabel' => null])
<x-admin.layout :title="$title" bare :tabbar="false">
    <form method="POST" action="{{ $action }}" {{ $attributes }}>
        @csrf
        @if ($method !== 'POST') @method($method) @endif

        <div class="sticky top-0 z-20 flex flex-wrap items-center justify-between gap-3 border-b border-neutral-200 bg-white px-4 py-3.5 md:px-9">
            <div class="flex min-w-0 items-center gap-3">
                <a href="{{ $back }}" class="flex shrink-0 items-center gap-1.5 font-medium text-neutral-600 hover:text-neutral-900">
                    <x-admin.icon name="back" class="size-4!" /> {{ $backLabel }}
                </a>
                <span class="text-neutral-300 max-sm:hidden" aria-hidden="true">/</span>
                <h1 class="truncate text-base font-bold max-sm:sr-only">{{ $title }}</h1>
            </div>
            <div class="flex gap-2.5 max-md:fixed max-md:inset-x-0 max-md:bottom-0 max-md:z-20 max-md:border-t max-md:border-neutral-200 max-md:bg-white max-md:p-3">
                @if ($delete)
                    <button type="button" data-url="{{ $delete }}" data-name="{{ $name }}" x-data x-on:click="$dispatch('ask-delete', { url: $el.dataset.url, name: $el.dataset.name })"
                        class="btn btn-ghost h-10! text-red-700! hover:bg-red-50!">{{ __('common.delete') }}</button>
                @endif
                <a href="{{ $back }}" class="btn btn-secondary h-10! max-md:flex-1">{{ __('common.cancel') }}</a>
                <button type="submit" class="btn btn-primary h-10! px-7! font-bold max-md:flex-1">{{ $saveLabel ?? __('common.save') }}</button>
            </div>
        </div>

        <div class="p-4 max-md:pb-28 md:px-9 md:pt-6 md:pb-10">
            <x-admin.flash />
            @if ($errors->any())
                <x-admin.alert type="error" class="mb-4">{{ $errors->first() }}</x-admin.alert>
            @endif
            {{ $notice ?? '' }}
            <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:gap-6">
                <div class="min-w-0 flex-1 space-y-4">{{ $slot }}</div>
                @isset($side)
                    <aside class="grid items-start gap-4 md:grid-cols-2 xl:w-[360px] xl:shrink-0 xl:grid-cols-1">{{ $side }}</aside>
                @endisset
            </div>
        </div>
    </form>
    {{ $after ?? '' }}
</x-admin.layout>
