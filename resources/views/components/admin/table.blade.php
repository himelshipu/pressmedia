<div {{ $attributes->class('relative overflow-x-auto border-y border-neutral-200') }}>
    <table class="min-w-full divide-y divide-neutral-200 text-left text-sm">
        <thead class="text-xs font-semibold text-neutral-500 [&_th]:px-3 [&_th]:py-2 [&_th]:whitespace-nowrap">
            {{ $head }}
        </thead>
        <tbody class="divide-y divide-neutral-100 [&_td]:px-3 [&_td]:py-2 [&_tr]:hover:bg-neutral-50">
            {{ $slot }}
        </tbody>
    </table>
</div>
