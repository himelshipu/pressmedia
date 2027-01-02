{{-- The stories that are running as live pages. --}}
<x-admin.layout :title="__('live.title')" :subtitle="__('live.intro')">
    <div class="card overflow-x-auto">
        @if (count($stories) === 0)
            <x-admin.empty-state icon="live" :title="__('live.none')" :text="__('live.none_hint')" />
        @else
            <table class="tbl">
                <thead>
                    <tr>
                        <th>{{ __('live.story') }}</th>
                        <th class="text-right max-sm:hidden">{{ __('live.count') }}</th>
                        <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stories as $story)
                        <tr>
                            <td>
                                <a href="{{ route('admin.news.live', $story) }}" class="flex items-center gap-3 font-bn text-[15px] font-semibold hover:text-brand">
                                    <span class="size-2 shrink-0 rounded-full bg-alert" aria-hidden="true"></span>
                                    {{ $story->title }}
                                </a>
                            </td>
                            <td class="text-right tabular-nums max-sm:hidden">{{ number_format($story->live_updates_count) }}</td>
                            <td class="text-right"><a href="{{ route('admin.news.live', $story) }}" class="btn btn-secondary btn-sm">{{ __('live.add') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-admin.layout>
