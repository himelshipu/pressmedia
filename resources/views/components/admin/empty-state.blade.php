@props(['title', 'text' => null, 'icon' => 'inbox'])
<div {{ $attributes->class('flex flex-col items-center px-6 py-12 text-center') }}>
    <span class="flex size-12 items-center justify-center rounded-full bg-neutral-100 text-neutral-500">
        <x-admin.icon :name="$icon" class="size-6!" />
    </span>
    <p class="mt-4 font-semibold">{{ $title }}</p>
    @if ($text)
        <p class="mt-1 max-w-sm text-sm text-neutral-600">{{ $text }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-5 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
