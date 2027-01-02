@props(['title', 'hint', 'href', 'tone' => 'info'])
<li>
    <a href="{{ $href }}" class="flex gap-3 py-2.5 hover:bg-neutral-50">
        <span @class([
            'flex size-7 shrink-0 items-center justify-center rounded-lg font-bold',
            'bg-amber-100 text-amber-700' => $tone === 'amber',
            'bg-red-100 text-red-700' => $tone === 'red',
            'bg-[#e6f0f4] text-brand' => $tone === 'info',
        ]) aria-hidden="true">{{ $tone === 'info' ? 'i' : '!' }}</span>
        <span>
            <span class="block font-semibold">{{ $title }}</span>
            <span class="block text-[13px] text-neutral-500">{{ $hint }}</span>
        </span>
    </a>
</li>
