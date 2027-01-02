{{-- docs/design/admin/html/news-list.html --}}
@php
    $user = auth()->user();
    $canDelete = $user->can('news.delete');
    $tabs = ['' => __('news.all'), 'published' => __('news.states.published'), 'draft' => __('news.drafts'), 'scheduled' => __('news.states.scheduled')];
    if (feature('live')) { $tabs['live'] = __('news.live_tab'); }
    if ($canDelete) { $tabs['trash'] = __('news.trash'); }
    $chips = ['published' => 'green', 'scheduled' => 'blue', 'draft' => 'gray'];
    $kept = array_filter(['category' => $filters['category'], 'reporter' => $filters['reporter'], 'search' => $filters['search'], 'date' => $filters['date']?->format('Y-m-d')]);
    $when = function (?\Illuminate\Support\Carbon $time): string {
        return match (true) {
            $time === null => '—',
            $time->isToday() => $time->isFuture() ? __('news.today_at', ['time' => $time->format('g:i A')]) : $time->format('h:i A'),
            $time->isYesterday() => __('news.yesterday'),
            default => $time->format($time->isCurrentYear() ? 'j M' : 'j M Y'),
        };
    };
    $th = 'px-3 py-3 font-semibold border-b border-neutral-200';
    $td = 'px-3 py-3 border-b border-rule';
    $canCard = feature('photocard') && $user->can('photocards.create');
@endphp
<x-admin.layout :title="__('news.title')"
    :subtitle="__('news.summary', ['total' => number_format($counts['']), 'today' => number_format($today)])">
    <x-slot:actions>
        @can('create', \App\Models\News::class)
            <a href="{{ route('admin.news.create') }}" class="btn btn-primary max-md:hidden">
                <x-admin.icon name="plus" class="size-4!" /> {{ __('news.new') }}
            </a>
        @endcan
    </x-slot:actions>

    <nav aria-label="{{ __('news.views') }}" class="tabs">
        @foreach ($tabs as $status => $label)
            <a href="{{ route('admin.news.index', array_filter(['status' => $status, ...$kept])) }}" class="tab" @if ($filters['status'] === $status) aria-current="page" @endif>
                {{ $label }}
                @isset($counts[$status]) <span class="tab-count">{{ number_format($counts[$status]) }}</span> @endisset
            </a>
        @endforeach
    </nav>

    <form method="GET" role="search" class="flex flex-wrap items-center gap-2.5">
        <input type="hidden" name="status" value="{{ $filters['status'] }}">
        <label class="flex h-10 flex-[1_1_280px] items-center gap-2 rounded-[10px] border border-neutral-200 bg-white px-3 text-neutral-500 focus-within:border-brand">
            <x-admin.icon name="search" class="size-4!" />
            <input type="search" name="search" data-slash-focus value="{{ $filters['search'] }}" placeholder="{{ __('news.search') }}" aria-label="{{ __('news.search') }}" class="min-w-0 flex-1 bg-transparent text-neutral-900 outline-none">
        </label>
        <div class="max-sm:min-w-0 max-sm:flex-[1_1_45%]">
            <select name="category" class="filter-control" data-prefix="{{ __('news.filter_category') }}" aria-label="{{ __('news.category') }}" x-data x-on:change="$el.form.requestSubmit()">
                <option value="">{{ __('news.any') }}</option>
                @foreach ($categories as $id => $name)
                    <option value="{{ $id }}" @selected($filters['category'] === $id)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="max-sm:min-w-0 max-sm:flex-[1_1_45%]">
            <select name="reporter" class="filter-control" data-prefix="{{ __('news.filter_reporter') }}" aria-label="{{ __('news.reporter') }}" x-data x-on:change="$el.form.requestSubmit()">
                <option value="">{{ __('news.any') }}</option>
                @foreach ($reporters as $id => $name)
                    <option value="{{ $id }}" @selected($filters['reporter'] === $id)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="max-sm:w-full">
            <input type="date" name="date" class="filter-control" data-placeholder="{{ __('news.any_date') }}" value="{{ $filters['date']?->format('Y-m-d') }}" aria-label="{{ __('news.date') }}" x-data x-on:change="$el.form.requestSubmit()">
        </div>
        @if ($kept !== [])
            <a href="{{ route('admin.news.index', array_filter(['status' => $filters['status']])) }}" class="btn btn-ghost btn-sm">{{ __('common.reset') }}</a>
        @endif
    </form>

    <div x-data="{ menu: null, x: 0, y: 0, ask: { url: '', text: '' },
            open(id, button) {
                if (this.menu === id) { this.menu = null; return; }
                const box = button.getBoundingClientRect();
                this.x = window.innerWidth - box.right;
                this.y = box.bottom + 220 > window.innerHeight ? Math.max(8, box.top - 220) : box.bottom + 4;
                this.menu = id;
            } }"
        x-on:keydown.escape.window="menu = null" x-on:scroll.window="menu = null" class="flex flex-col gap-4 md:gap-5">
        <div class="card overflow-hidden">
            @if ($news->isEmpty())
                <x-admin.empty-state icon="news" :title="__('news.empty')" />
            @else
                <table class="w-full border-collapse">
                    <thead class="text-left text-xs tracking-[0.5px] text-neutral-500 uppercase max-md:sr-only">
                        <tr>
                            <th class="{{ $th }} pl-[18px]!">{{ __('news.columns.news') }}</th>
                            <th class="{{ $th }} max-xl:hidden">{{ __('news.columns.category') }}</th>
                            <th class="{{ $th }} max-md:hidden">{{ __('news.columns.status') }}</th>
                            <th class="{{ $th }} text-right max-lg:hidden">{{ __('news.columns.readers') }}</th>
                            <th class="{{ $th }} max-lg:hidden">{{ __($trash ? 'news.columns.deleted' : 'news.columns.published') }}</th>
                            <th class="{{ $th }} pr-[18px]!"><span class="sr-only">{{ __('news.columns.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($news as $item)
                            @php
                                $state = $item->state();
                                $byline = $item->reporter?->name ?? $item->byline_text;
                                $status = $state === 'scheduled' ? __('news.scheduled_at', ['time' => $item->published_at->format('g:i A')]) : __('news.states.'.$state);
                                $time = $trash ? $when($item->deleted_at) : $when($state === 'draft' ? null : $item->published_at);
                                $meta = array_filter([
                                    $byline,
                                    $item->user ? __('news.by', ['name' => $item->user->name]) : null,
                                    $state === 'draft' ? __('news.edited', ['time' => $item->updated_at->diffForHumans(short: true)]) : null,
                                ]);
                            @endphp
                            <tr class="last:*:border-b-0 hover:bg-neutral-50">
                                <td class="{{ $td }} w-full max-w-0 pl-3.5! md:pl-[18px]!">
                                    <div class="flex items-center gap-3 md:gap-3.5">
                                        @if ($item->thumbnail)
                                            <img src="{{ $item->thumbnail->url(150) }}" alt="" width="72" height="48" loading="lazy" class="aspect-[3/2] w-16 shrink-0 rounded-lg object-cover md:w-[72px]">
                                        @else
                                            <span class="flex aspect-[3/2] w-16 shrink-0 items-center justify-center rounded-lg border border-dashed border-neutral-300 bg-neutral-100 text-center text-[11px] leading-tight text-neutral-500 md:w-[72px]">{{ __('news.no_picture') }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            @if ($trash)
                                                <span class="line-clamp-2 font-bn text-[15px] leading-snug font-semibold">{{ $item->title }}</span>
                                            @else
                                                <a href="{{ route('admin.news.edit', $item) }}" class="line-clamp-2 font-bn text-[15px] leading-snug font-semibold hover:text-brand">{{ $item->title }}</a>
                                            @endif
                                            <div class="mt-0.5 flex flex-wrap items-center gap-x-1.5 gap-y-1 text-xs text-neutral-500">
                                                <span class="md:hidden"><x-admin.badge :color="$chips[$state]">{{ $status }}</x-admin.badge></span>
                                                <span>{{ implode(' · ', $meta) }}</span>
                                                <span class="md:hidden">· {{ $item->category->name }}@if ($time !== '—') · {{ $time }}@endif</span>
                                                @if ($item->is_lead) <span class="mark bg-[#e6f0f4] text-brand">{{ __('news.lead') }}</span> @endif
                                                @if ($item->is_live && feature('live')) <span class="mark bg-red-100 text-red-700">{{ trans_choice('news.live_mark', $item->live_updates_count) }}</span> @endif
                                                @if ($item->is_breaking) <span class="mark bg-amber-100 text-amber-800">{{ __('news.breaking') }}</span> @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="{{ $td }} font-bn whitespace-nowrap max-xl:hidden">{{ $item->category->name }}</td>
                                <td class="{{ $td }} whitespace-nowrap max-md:hidden"><x-admin.badge :color="$chips[$state]">{{ $status }}</x-admin.badge></td>
                                <td @class([$td, 'text-right tabular-nums max-lg:hidden', 'font-semibold' => $state === 'published', 'text-neutral-500' => $state !== 'published'])>{{ $state === 'published' ? number_format((int) $item->views) : '—' }}</td>
                                <td class="{{ $td }} whitespace-nowrap text-neutral-600 max-lg:hidden">{{ $time }}</td>
                                <td class="{{ $td }} pr-2! text-right md:pr-[18px]!">
                                    <button type="button" x-on:click.stop="open({{ $item->id }}, $el)" x-bind:aria-expanded="menu === {{ $item->id }}" aria-haspopup="menu"
                                        class="inline-flex size-8 cursor-pointer items-center justify-center rounded-lg text-neutral-500 hover:bg-neutral-100">
                                        <x-admin.icon name="more" /><span class="sr-only">{{ __('news.more') }}</span>
                                    </button>
                                    <template x-if="menu === {{ $item->id }}">
                                        <div role="menu" class="pop fixed! z-50 w-52 text-left" x-bind:style="`right:${x}px;top:${y}px`" x-on:click.outside="menu = null">
                                            @if ($trash)
                                                <form method="POST" action="{{ route('admin.news.restore', $item->id) }}">
                                                    @csrf
                                                    <button type="submit" role="menuitem" class="pop-option w-full">{{ __('news.restore') }}</button>
                                                </form>
                                                <button type="button" role="menuitem" class="pop-option w-full text-red-700"
                                                    data-url="{{ route('admin.news.force-destroy', $item->id) }}" data-text="{{ __('news.purge_confirm', ['title' => $item->title]) }}"
                                                    x-on:click="ask = { url: $el.dataset.url, text: $el.dataset.text }; menu = null; $dispatch('open-modal', 'remove-news')">{{ __('news.purge') }}</button>
                                            @else
                                                <a href="{{ route('admin.news.edit', $item) }}" role="menuitem" class="pop-option">{{ __('news.open') }}</a>
                                                @if ($state === 'published')
                                                    <a href="{{ $item->url() }}" target="_blank" rel="noopener" role="menuitem" class="pop-option">{{ __('news.view') }}</a>
                                                @endif
                                                @if ($item->is_live && feature('live') && $user->can('live-updates.create'))
                                                    <a href="{{ route('admin.news.live', $item) }}" role="menuitem" class="pop-option">{{ __('live.manage') }}</a>
                                                @endif
                                                @if ($canCard && $state === 'published')
                                                    <a href="{{ route('admin.photocards.create', $item->id) }}" role="menuitem" class="pop-option">{{ __('news.photocard') }}</a>
                                                @endif
                                                @if ($canDelete)
                                                    <button type="button" role="menuitem" class="pop-option w-full text-red-700"
                                                        data-url="{{ route('admin.news.destroy', $item) }}" data-text="{{ __('news.trash_confirm', ['title' => $item->title]) }}"
                                                        x-on:click="ask = { url: $el.dataset.url, text: $el.dataset.text }; menu = null; $dispatch('open-modal', 'remove-news')">{{ __('news.to_trash') }}</button>
                                                @endif
                                            @endif
                                        </div>
                                    </template>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        @if ($news->isNotEmpty())
            <div class="flex items-center justify-between gap-3 text-neutral-500">
                <span>{{ __('news.showing', ['from' => $news->firstItem(), 'to' => $news->lastItem()]) }}</span>
                <div class="flex gap-2">
                    @foreach (['previous' => $news->previousPageUrl(), 'next' => $news->nextPageUrl()] as $key => $url)
                        @if ($url)
                            <a href="{{ $url }}" class="btn btn-secondary btn-sm">{{ __('news.'.$key) }}</a>
                        @else
                            <span class="btn btn-secondary btn-sm opacity-50" aria-disabled="true">{{ __('news.'.$key) }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        <x-admin.modal name="remove-news" :title="__('common.confirm_title')">
            <p x-text="ask.text"></p>
            <x-slot:footer>
                <form method="dialog"><x-admin.button variant="secondary">{{ __('common.cancel') }}</x-admin.button></form>
                <form method="POST" x-bind:action="ask.url">
                    @csrf
                    @method('DELETE')
                    <x-admin.button variant="danger">{{ __('common.delete') }}</x-admin.button>
                </form>
            </x-slot:footer>
        </x-admin.modal>
    </div>
</x-admin.layout>
