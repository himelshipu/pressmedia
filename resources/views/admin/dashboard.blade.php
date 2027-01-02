<x-admin.layout :title="__('admin.dashboard.title')">
    <x-slot:actions>
        @can('create', \App\Models\News::class)
            <x-admin.button :href="route('admin.news.create')" class="px-6!">
                <x-admin.icon name="pen" class="size-4!" /> {{ __('news.new') }}
            </x-admin.button>
        @endcan
    </x-slot:actions>

    <dl class="grid grid-cols-2 border-b border-neutral-200 pb-5 sm:grid-cols-4">
        @foreach ([
            'published_today' => [$publishedCount, route('admin.news.index', ['status' => 'published', 'date' => now()->toDateString()])],
            'drafts' => [$draftCount, route('admin.news.index', ['status' => 'draft'])],
            'scheduled' => [$scheduledCount, route('admin.news.index', ['status' => 'scheduled'])],
            'views_today' => [$viewsToday, auth()->user()->can('analytics.view') ? route('admin.analytics') : null],
        ] as $key => [$number, $address])
            <div class="border-neutral-200 py-2 odd:pr-4 even:border-l even:pl-4 sm:border-l sm:px-6 sm:first:border-l-0 sm:first:pl-0">
                <dt class="text-xs text-neutral-500">{{ __('admin.dashboard.'.$key) }}</dt>
                <dd class="mt-1 text-3xl font-semibold tabular-nums">
                    @if ($address) <a href="{{ $address }}" class="hover:text-brand">{{ number_format($number) }}</a> @else {{ number_format($number) }} @endif
                </dd>
            </div>
        @endforeach
    </dl>

    <div class="mt-6 grid gap-10 xl:grid-cols-3">
        <x-admin.card :title="__('admin.dashboard.drafts')" flush>
            @forelse ($drafts as $item)
                <a href="{{ route('admin.news.edit', $item) }}" class="block border-b border-neutral-100 py-2.5 last:border-0 hover:bg-neutral-50">
                    <span class="line-clamp-2 text-[15px] font-semibold">{{ $item->title }}</span>
                    <span class="text-xs text-neutral-500">{{ $item->updated_at->diffForHumans() }}</span>
                </a>
            @empty
                <p class="py-6 text-sm text-neutral-500">{{ __('admin.dashboard.no_drafts') }}</p>
            @endforelse
        </x-admin.card>

        <x-admin.card :title="__('admin.dashboard.published_today')" flush>
            @forelse ($published as $item)
                <a href="{{ route('admin.news.edit', $item) }}" class="block border-b border-neutral-100 py-2.5 last:border-0 hover:bg-neutral-50">
                    <span class="line-clamp-2 text-[15px] font-semibold">{{ $item->title }}</span>
                    <span class="text-xs text-neutral-500">{{ $item->category->name }} · {{ $item->published_at->format('g:i A') }}</span>
                </a>
            @empty
                <p class="py-6 text-sm text-neutral-500">{{ __('admin.dashboard.nothing_today') }}</p>
            @endforelse
        </x-admin.card>

        <x-admin.card :title="__('admin.dashboard.most_read')" flush>
            @forelse ($mostRead as $item)
                <a href="{{ route('admin.news.edit', $item) }}" class="flex items-baseline gap-3 border-b border-neutral-100 py-2.5 last:border-0 hover:bg-neutral-50">
                    <span class="w-4 text-sm font-semibold text-neutral-400 tabular-nums">{{ $loop->iteration }}</span>
                    <span class="line-clamp-2 min-w-0 flex-1 text-[15px] font-semibold">{{ $item->title }}</span>
                    <span class="text-sm tabular-nums">{{ number_format((int) $item->period_views) }}</span>
                </a>
            @empty
                <p class="py-6 text-sm text-neutral-500">{{ __('admin.dashboard.no_views') }}</p>
            @endforelse
        </x-admin.card>
    </div>
</x-admin.layout>
