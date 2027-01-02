<x-admin.layout :title="__('analytics.title')">
    <x-slot:actions>
        <nav aria-label="{{ __('analytics.period') }}" class="segmented">
            @foreach ([7, 30] as $option)
                <a href="{{ route('admin.analytics', ['days' => $option]) }}" @if ($days === $option) aria-current="page" @endif>{{ __('analytics.days', ['count' => $option]) }}</a>
            @endforeach
        </nav>
    </x-slot:actions>

    <x-admin.card class="max-w-xs">
        <p class="font-medium text-neutral-500">{{ __('analytics.total', ['count' => $days]) }}</p>
        <p class="mt-1.5 text-[30px] leading-tight font-bold tabular-nums">{{ number_format($total) }}</p>
    </x-admin.card>

    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
        <x-admin.card :title="__('analytics.stories')" flush class="overflow-hidden">
            @php $top = max(1, (int) $stories->max('period_views')); @endphp
            @forelse ($stories as $item)
                <a href="{{ route('admin.news.edit', $item) }}" class="block border-t border-rule px-[18px] py-2.5 hover:bg-neutral-50 sm:px-[22px]">
                    <span class="flex items-baseline gap-3">
                        <span class="min-w-0 flex-1 truncate font-bn text-[15px] font-semibold">{{ $item->title }}</span>
                        <span class="text-sm tabular-nums">{{ number_format((int) $item->period_views) }}</span>
                    </span>
                    <span class="mt-1 block h-1 bg-neutral-100" aria-hidden="true"><span class="block h-full bg-brand" style="width: {{ round((int) $item->period_views / $top * 100, 1) }}%"></span></span>
                    <span class="text-xs text-neutral-500">{{ $item->category->name }} · {{ __('analytics.all_time', ['count' => number_format((int) $item->views)]) }}</span>
                </a>
            @empty
                <x-admin.empty-state icon="chart" :title="__('analytics.empty')" />
            @endforelse
        </x-admin.card>

        <div class="space-y-4">
            @foreach (['reporters' => $reporters, 'accounts' => $accounts] as $key => $rows)
                <x-admin.card :title="__('analytics.'.$key)" flush class="overflow-hidden">
                    @if ($rows->isEmpty())
                        <x-admin.empty-state icon="chart" :title="__('analytics.empty')" />
                    @else
                        <table class="tbl">
                            <thead>
                                <tr>
                                    <th>{{ __('analytics.name') }}</th>
                                    <th class="text-right!">{{ __('analytics.published') }}</th>
                                    <th class="text-right!">{{ __('analytics.views') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $row)
                                    <tr>
                                        <td class="font-bn">{{ $row->name }}</td>
                                        <td class="text-right tabular-nums">{{ number_format((int) $row->period_stories) }}</td>
                                        <td class="text-right font-semibold tabular-nums">{{ number_format((int) $row->period_views) }}</td>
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
