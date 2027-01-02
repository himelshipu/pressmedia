<x-admin.layout :title="__('analytics.title')">
    <x-slot:actions>
        <nav aria-label="{{ __('analytics.period') }}" class="flex gap-1">
            @foreach ([7, 30] as $option)
                <x-admin.button :variant="$days === $option ? 'primary' : 'ghost'" :href="route('admin.analytics', ['days' => $option])" :aria-current="$days === $option ? 'page' : false">
                    {{ __('analytics.days', ['count' => $option]) }}
                </x-admin.button>
            @endforeach
        </nav>
    </x-slot:actions>

    <p class="text-xs text-neutral-500">{{ __('analytics.total', ['count' => $days]) }}</p>
    <p class="text-4xl font-semibold tabular-nums">{{ number_format($total) }}</p>

    <div class="mt-8 grid grid-cols-1 items-start gap-10 xl:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
        <x-admin.card :title="__('analytics.stories')" flush>
            @php $top = max(1, (int) $stories->max('period_views')); @endphp
            @forelse ($stories as $item)
                <a href="{{ route('admin.news.edit', $item) }}" class="block border-b border-neutral-100 py-2 last:border-0 hover:bg-neutral-50">
                    <span class="flex items-baseline gap-3">
                        <span class="min-w-0 flex-1 truncate text-[15px] font-semibold">{{ $item->title }}</span>
                        <span class="text-sm tabular-nums">{{ number_format((int) $item->period_views) }}</span>
                    </span>
                    <span class="mt-1 block h-1 bg-neutral-100" aria-hidden="true"><span class="block h-full bg-brand" style="width: {{ round((int) $item->period_views / $top * 100, 1) }}%"></span></span>
                    <span class="text-xs text-neutral-500">{{ $item->category->name }} · {{ __('analytics.all_time', ['count' => number_format((int) $item->views)]) }}</span>
                </a>
            @empty
                <p class="py-6 text-sm text-neutral-500">{{ __('analytics.empty') }}</p>
            @endforelse
        </x-admin.card>

        <div class="space-y-10">
            @foreach (['reporters' => $reporters, 'accounts' => $accounts] as $key => $rows)
                <x-admin.card :title="__('analytics.'.$key)" flush>
                    @if ($rows->isEmpty())
                        <p class="py-6 text-sm text-neutral-500">{{ __('analytics.empty') }}</p>
                    @else
                        <table class="w-full text-left text-sm">
                            <thead class="text-xs text-neutral-500">
                                <tr class="border-b border-neutral-200">
                                    <th class="py-2 font-medium">{{ __('analytics.name') }}</th>
                                    <th class="py-2 pl-3 text-right font-medium">{{ __('analytics.published') }}</th>
                                    <th class="py-2 pl-3 text-right font-medium">{{ __('analytics.views') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-100">
                                @foreach ($rows as $row)
                                    <tr>
                                        <td class="py-2">{{ $row->name }}</td>
                                        <td class="py-2 pl-3 text-right tabular-nums">{{ number_format((int) $row->period_stories) }}</td>
                                        <td class="py-2 pl-3 text-right font-semibold tabular-nums">{{ number_format((int) $row->period_views) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </x-admin.card>
            @endforeach
        </div>
    </div>
</x-admin.layout>
