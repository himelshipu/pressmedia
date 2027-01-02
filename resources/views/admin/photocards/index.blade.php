<x-admin.layout :title="__('photocards.title')">
    <div class="grid grid-cols-1 gap-10 xl:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">
        <x-admin.card :title="__('photocards.make')" flush>
            @forelse ($stories as $item)
                <a href="{{ route('admin.photocards.create', $item->id) }}" class="block border-b border-neutral-100 py-2.5 last:border-0 hover:bg-neutral-50">
                    <span class="line-clamp-2 text-[15px] font-semibold">{{ $item->title }}</span>
                    <span class="text-xs text-neutral-500">{{ $item->published_at->format('j M, g:i A') }}</span>
                </a>
            @empty
                <p class="py-6 text-sm text-neutral-500">{{ __('photocards.no_stories') }}</p>
            @endforelse
        </x-admin.card>

        <x-admin.card :title="__('photocards.made')">
            @if ($cards->isEmpty())
                <p class="text-sm text-neutral-500">{{ __('photocards.empty') }}</p>
            @else
                <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                    @foreach ($cards as $card)
                        <li>
                            <img src="{{ $card->url() }}" alt="{{ $card->news?->title }}" width="1080" height="1080" loading="lazy" class="aspect-square w-full rounded">
                            <div class="mt-1 flex items-center justify-between">
                                <a href="{{ $card->url() }}" download="photocard-{{ $card->id }}.png" class="text-sm font-semibold text-brand">{{ __('photocards.download') }}</a>
                                <x-admin.delete-button :action="route('admin.photocards.destroy', $card)" :name="$card->news?->title ?? ''" :id="'delete-card-'.$card->id" />
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4">{{ $cards->links() }}</div>
            @endif
        </x-admin.card>
    </div>
</x-admin.layout>
