@props(['title', 'text' => null, 'icon' => 'inbox'])
<div {{ $attributes->class('flex flex-col items-center px-6 py-10 text-center') }}>
    <span class="flex size-11 items-center justify-center rounded-xl bg-neutral-100 text-neutral-500">
        <x-admin.icon :name="$icon" class="size-5!" />
    </span>
    <p class="mt-3 font-semibold">{{ $title }}</p>
    @if ($text)
        <p class="mt-1 max-w-sm text-[13px] text-neutral-500">{{ $text }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-4 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
