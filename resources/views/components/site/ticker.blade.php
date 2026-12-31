@props(['items'])
@if ($items->isNotEmpty())
    <div class="border-b border-neutral-200 bg-neutral-50 dark:border-neutral-800 dark:bg-neutral-900">
        <div class="shell flex h-11 items-center gap-4">
            <span class="shrink-0 rounded bg-red-700 px-2.5 py-0.5 text-sm font-semibold text-white">● {{ __('site.breaking') }}</span>
            <div class="min-w-0 flex-1 overflow-hidden whitespace-nowrap">
                {{-- Two copies scroll by half the width, so the line never ends. --}}
                <div class="ticker-track flex w-max" style="--ticker-duration: {{ max(20, $items->count() * 12) }}s">
                    @foreach ([false, true] as $copy)
                        <ul class="flex" @if ($copy) aria-hidden="true" @endif>
                            @foreach ($items as $item)
                                <li class="flex items-center">
                                    <a href="{{ $item->url() }}" class="hover:text-brand-ink" @if ($copy) tabindex="-1" @endif>{{ $item->title }}</a>
                                    <span class="mx-6 size-2 rounded-full bg-red-700" aria-hidden="true"></span>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
