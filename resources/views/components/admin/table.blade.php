<div {{ $attributes->class('overflow-x-auto rounded-xl border border-neutral-200 bg-white shadow-xs') }}>
    <table class="min-w-full divide-y divide-neutral-200 text-left text-sm">
        <thead class="bg-neutral-50 text-xs font-semibold tracking-wide text-neutral-600 uppercase [&_th]:px-4 [&_th]:py-3 [&_th]:whitespace-nowrap">
            {{ $head }}
        </thead>
        <tbody class="divide-y divide-neutral-100 [&_td]:px-4 [&_td]:py-3 [&_tr]:hover:bg-neutral-50">
            {{ $slot }}
        </tbody>
    </table>
</div>
