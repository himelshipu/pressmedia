{{-- The search box above a table. Extra fields to keep go in the slot. --}}
@props(['value' => '', 'label'])
<form method="GET" role="search" {{ $attributes->class('flex h-10 w-full max-w-md items-center gap-2 rounded-[10px] border border-neutral-200 bg-white px-3 text-neutral-500 focus-within:border-brand') }}>
    {{ $slot }}
    <x-admin.icon name="search" class="size-4!" />
    <input type="search" name="search" data-slash-focus value="{{ $value }}" placeholder="{{ $label }}" aria-label="{{ $label }}" class="min-w-0 flex-1 bg-transparent text-neutral-900 outline-none">
</form>
