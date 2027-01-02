{{-- docs/design/admin/html/dashboard.html --}}
@php
    $user = auth()->user();
    $hour = now()->hour;
    $part = $hour < 12 ? 'morning' : ($hour < 17 ? 'afternoon' : 'evening');
    $canWrite = $user->can('create', \App\Models\News::class);
    $short = fn (int $n): string => $n < 1000 ? (string) $n : round($n / 1000, $n < 10000 ? 1 : 0).'k';
    $weekday = now()->translatedFormat('l');
    $difference = $publishedToday - $publishedYesterday;
    $change = $readersLastWeek > 0 ? (int) round(($readersToday - $readersLastWeek) / $readersLastWeek * 100) : null;
    $avatars = ['bg-blue-100 text-blue-700', 'bg-pink-100 text-pink-700', 'bg-green-100 text-green-700', 'bg-amber-100 text-amber-700', 'bg-violet-100 text-violet-700'];
    $attention = $oldDrafts > 0 || $noPicture > 0 || $endingPins->isNotEmpty();
@endphp
<x-admin.layout :title="__('admin.dashboard.title')"
    :heading="__('admin.dashboard.greeting.'.$part, ['name' => \Illuminate\Support\Str::before($user->name.' ', ' ')])"
    :subtitle="__('admin.dashboard.site_live', ['date' => now()->translatedFormat('l, j F Y')])">
    <x-slot:actions>
        <form method="GET" action="{{ route('admin.news.index') }}" role="search"
            class="flex h-[42px] w-[260px] items-center gap-2 rounded-[10px] border border-neutral-200 bg-white px-3 text-neutral-500 focus-within:border-brand max-sm:w-full">
            <x-admin.icon name="search" class="size-4!" />
            <input type="search" name="search" data-slash-focus placeholder="{{ __('admin.dashboard.search') }}" aria-label="{{ __('admin.dashboard.search_label') }}"
                class="min-w-0 flex-1 bg-transparent text-neutral-900 outline-none">
            <kbd class="rounded-[5px] border border-neutral-200 px-[5px] py-px font-sans text-[11px] max-md:hidden">/</kbd>
        </form>
        @if (feature('live') && $user->can('live-updates.create'))
            <a href="{{ route('admin.live.index') }}" class="btn btn-secondary">
                <span class="size-2 rounded-full bg-alert" aria-hidden="true"></span> {{ __('admin.dashboard.live_update') }}
            </a>
        @endif
        @if ($canWrite)
            <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                <x-admin.icon name="plus" class="size-4!" /> {{ __('news.new') }}
            </a>
        @endif
    </x-slot:actions>

    <section class="grid grid-cols-2 gap-3 md:gap-4 xl:grid-cols-4">
        <x-admin.stat :label="__('admin.dashboard.published_today')" :value="$publishedToday"
            :href="route('admin.news.index', ['status' => 'published', 'date' => now()->toDateString()])"
            :tone="$difference > 0 ? 'up' : 'muted'">
            @if ($difference > 0) ▲ {{ __('admin.dashboard.more_than_yesterday', ['count' => $difference]) }}
            @elseif ($difference < 0) ▼ {{ __('admin.dashboard.fewer_than_yesterday', ['count' => -$difference]) }}
            @else {{ __('admin.dashboard.same_as_yesterday') }} @endif
        </x-admin.stat>
        <x-admin.stat :label="__('admin.dashboard.readers_today')" :value="$readersToday"
            :href="$user->can('analytics.view') ? route('admin.analytics') : null" :tone="($change ?? 0) > 0 ? 'up' : 'muted'">
            @if ($change === null) {{ __('admin.dashboard.no_last_week', ['day' => $weekday]) }}
            @else {{ $change > 0 ? '▲' : ($change < 0 ? '▼' : '') }} {{ __('admin.dashboard.versus_last_week', ['percent' => abs($change), 'day' => $weekday]) }} @endif
        </x-admin.stat>
        <x-admin.stat :label="__('admin.dashboard.drafts_waiting')" :value="$draftCount"
            :href="route('admin.news.index', ['status' => 'draft'])" :tone="$oldDrafts > 0 ? 'warn' : 'muted'">
            {{ trans_choice('admin.dashboard.older_than_day', $oldDrafts) }}
        </x-admin.stat>
        <x-admin.stat :label="__('admin.dashboard.breaking_now')" :value="$breakingCount">
            @if (feature('live')) {{ trans_choice('admin.dashboard.live_running', $liveCount) }} @endif
        </x-admin.stat>
    </section>

    <section class="grid gap-4 xl:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)]">
        <x-admin.card x-data="{ days: 7 }" class="min-w-0">
            <div class="flex flex-wrap items-center justify-between gap-2">
                @foreach ($charts as $count => $series)
                    <h2 class="card-title" x-show="days === {{ $count }}" @if ($count !== 7) x-cloak @endif>{{ __('admin.dashboard.readers_over', ['count' => $count]) }}</h2>
                @endforeach
                <div class="segmented" role="group" aria-label="{{ __('admin.dashboard.period') }}">
                    @foreach ($charts as $count => $series)
                        <button type="button" x-on:click="days = {{ $count }}" x-bind:aria-pressed="days === {{ $count }}">{{ __('admin.dashboard.days', ['count' => $count]) }}</button>
                    @endforeach
                </div>
            </div>

            @foreach ($charts as $count => $series)
                @php $top = max(1, max($series)); $index = 0; @endphp
                <div x-show="days === {{ $count }}" @if ($count !== 7) x-cloak @endif>
                    @if (array_sum($series) === 0)
                        <x-admin.empty-state icon="chart" :title="__('admin.dashboard.no_readers')" />
                    @else
                        <ol @class(['mt-[22px] flex h-[200px] items-end border-b border-neutral-200 px-1', 'gap-2 sm:gap-[18px]' => $count === 7, 'gap-[3px] sm:gap-1.5' => $count !== 7])>
                            @foreach ($series as $day => $views)
                                @php $isToday = $day === now()->toDateString(); @endphp
                                <li class="flex min-w-0 flex-1 flex-col items-center justify-end gap-1.5" title="{{ \Illuminate\Support\Carbon::parse($day)->format('j M') }}: {{ number_format($views) }}">
                                    <span @class(['text-xs whitespace-nowrap', 'font-bold text-brand' => $isToday, 'text-neutral-500' => ! $isToday, 'invisible' => $count !== 7 && ! $isToday])>{{ $short($views) }}</span>
                                    <span @class(['w-full rounded-t-md', 'bg-brand' => $isToday, 'bg-[#cfe2ea]' => ! $isToday]) style="height: {{ max($views > 0 ? 3 : 0, (int) round($views / $top * 170)) }}px"></span>
                                </li>
                            @endforeach
                        </ol>
                        <div aria-hidden="true" @class(['flex px-1 pt-2 text-center text-xs text-neutral-500', 'gap-2 sm:gap-[18px]' => $count === 7, 'gap-[3px] sm:gap-1.5' => $count !== 7])>
                            @foreach ($series as $day => $views)
                                @php
                                    $date = \Illuminate\Support\Carbon::parse($day);
                                    $isToday = $date->isToday();
                                    $back = $count - 1 - $index++;
                                @endphp
                                <span @class(['flex min-w-0 flex-1 justify-center whitespace-nowrap', 'font-semibold text-neutral-900' => $isToday])>
                                    @if ($count === 7) {{ $isToday ? __('admin.dashboard.today') : $date->translatedFormat('D') }}
                                    @elseif ($back % 7 === 0) {{ $isToday ? __('admin.dashboard.today') : $date->format('j M') }} @endif
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </x-admin.card>

        <x-admin.card class="min-w-0">
            <div class="mb-2 flex items-center justify-between">
                <h2 class="card-title">{{ __('admin.dashboard.most_read') }}</h2>
                <a href="{{ $user->can('analytics.view') ? route('admin.analytics') : route('admin.news.index') }}" class="text-[13px] font-semibold text-brand">{{ __('admin.dashboard.see_all') }}</a>
            </div>
            @forelse ($mostRead as $item)
                <a href="{{ route('admin.news.edit', $item) }}" class="flex items-center gap-3 border-b border-rule py-2.5 last:border-0 hover:bg-neutral-50">
                    <span class="w-[22px] shrink-0 font-bold text-neutral-500">{{ $loop->iteration }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-bn font-semibold">{{ $item->title }}</span>
                        <span class="block truncate text-xs text-neutral-500">{{ implode(' · ', array_filter([$item->category?->name, $item->reporter?->name ?? $item->byline_text])) }}</span>
                    </span>
                    <b class="tabular-nums">{{ number_format((int) $item->period_views) }}</b>
                </a>
            @empty
                <x-admin.empty-state icon="chart" :title="__('admin.dashboard.no_views')" />
            @endforelse
        </x-admin.card>
    </section>

    <section @class(['grid gap-4 md:grid-cols-2', 'xl:grid-cols-3' => $push !== null])>
        <x-admin.card :title="__('admin.dashboard.attention')">
            @if (! $attention)
                <x-admin.empty-state icon="shield" :title="__('admin.dashboard.all_clear')" />
            @else
                <ul class="divide-y divide-rule">
                    @if ($oldDrafts > 0)
                        <x-admin.attention tone="amber" :href="route('admin.news.index', ['status' => 'draft'])"
                            :title="trans_choice('admin.dashboard.old_drafts', $oldDrafts)" :hint="__('admin.dashboard.old_drafts_hint')" />
                    @endif
                    @if ($noPicture > 0)
                        <x-admin.attention tone="red" :href="route('admin.news.index', ['status' => 'published'])"
                            :title="trans_choice('admin.dashboard.no_picture', $noPicture)" :hint="__('admin.dashboard.no_picture_hint')" />
                    @endif
                    @foreach ($endingPins as $pin)
                        @php $minutes = max(1, (int) now()->diffInMinutes($pin->expires_at)); @endphp
                        <x-admin.attention tone="info" :href="route('admin.homepage.index')"
                            :title="__('admin.dashboard.pin_ends', ['section' => $pin->section->heading(), 'time' => trim(($minutes >= 60 ? __('admin.dashboard.hours', ['count' => intdiv($minutes, 60)]) : '').' '.__('admin.dashboard.minutes', ['count' => $minutes % 60]))])"
                            :hint="__('admin.dashboard.pin_ends_hint')" />
                    @endforeach
                </ul>
            @endif
        </x-admin.card>

        <x-admin.card :title="__('admin.dashboard.team')">
            @forelse ($team as $member)
                <div class="flex items-center gap-3 py-[9px]">
                    <span class="avatar-dot {{ $avatars[$loop->index % count($avatars)] }}" aria-hidden="true">{{ mb_substr($member['name'], 0, 1) }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-semibold">{{ $member['name'] }}</span>
                        <span class="block text-xs text-neutral-500">{{ $member['role'] }}</span>
                    </span>
                    <span class="text-right">
                        <b class="tabular-nums">{{ $member['count'] }}</b>
                        <span class="block text-xs text-neutral-500">{{ __('admin.dashboard.published_word') }}</span>
                    </span>
                </div>
            @empty
                <x-admin.empty-state icon="users" :title="__('admin.dashboard.nobody_yet')" />
            @endforelse
        </x-admin.card>

        @if ($push !== null)
            <div class="flex flex-col gap-3 rounded-[14px] bg-rail px-[22px] py-5 text-[#c9d1db] md:max-xl:col-span-2">
                <h2 class="card-title text-white">{{ __('admin.dashboard.push') }}</h2>
                <p class="text-[13px]">{{ trans_choice('admin.dashboard.push_intro', $push['readers'], ['formatted' => number_format($push['readers'])]) }}</p>
                @if ($push['news'])
                    <p class="rounded-[10px] bg-rail-hover px-3.5 py-3 font-bn font-semibold text-white">{{ $push['news']->title }}</p>
                @else
                    <p class="rounded-[10px] bg-rail-hover px-3.5 py-3">{{ __('admin.dashboard.push_nothing') }}</p>
                @endif
                @error('push') <p class="text-[13px] text-red-300">{{ $message }}</p> @enderror
                <button type="button" x-data x-on:click="$dispatch('open-modal', 'send-push')" @disabled($push['news'] === null || $push['sent'] || $push['readers'] === 0)
                    class="mt-auto h-[42px] cursor-pointer rounded-[10px] bg-alert font-bold text-white disabled:cursor-default disabled:opacity-50">
                    {{ $push['sent'] ? __('admin.dashboard.push_sent') : __('admin.dashboard.push_send') }}
                </button>
            </div>
        @endif
    </section>

    @if ($push !== null && $push['news'] !== null && ! $push['sent'])
        <x-admin.modal name="send-push" :title="__('admin.dashboard.push_send')">
            <p class="font-bn font-semibold">{{ $push['news']->title }}</p>
            <p class="mt-2">{{ __('admin.dashboard.push_confirm') }}</p>
            <x-slot:footer>
                <form method="dialog"><x-admin.button variant="secondary">{{ __('common.cancel') }}</x-admin.button></form>
                <form method="POST" action="{{ route('admin.push.breaking', $push['news']->id) }}">
                    @csrf
                    <x-admin.button variant="danger">{{ __('admin.dashboard.push_send') }}</x-admin.button>
                </form>
            </x-slot:footer>
        </x-admin.modal>
    @endif
</x-admin.layout>
