{{-- docs/design/admin/html/homepage-manager.html --}}
@php
    $config = [
        'sections' => $rows,
        'suggest' => route('admin.news.suggest'),
        'words' => ['noEnd' => __('homepage.no_end'), 'ends' => __('homepage.ends')],
    ];
    $tones = [
        'lead' => 'bg-[#e6f0f4] text-brand', 'breaking' => 'bg-red-100 text-red-700', 'latest' => 'bg-neutral-100 text-neutral-700',
        'most_read' => 'bg-neutral-100 text-neutral-700', 'category' => 'bg-blue-100 text-blue-800', 'event' => 'bg-purple-100 text-purple-800',
        'video' => 'bg-gray-900 text-white', 'photo' => 'bg-gray-900 text-white',
    ];
@endphp
<x-admin.layout :title="__('homepage.title')" :subtitle="__('homepage.intro')">
    <x-slot:actions>
        <span x-data="{ dirty: false }" x-on:homepage-dirty.window="dirty = true" x-cloak x-show="dirty" class="text-[13px] font-medium text-amber-700">{{ __('homepage.unsaved') }}</span>
        <button type="button" x-data x-on:click="$dispatch('open-modal', 'add-section')" class="btn btn-secondary">+ {{ __('homepage.add') }}</button>
        <button type="submit" form="homepage" class="btn btn-primary font-bold">{{ __('homepage.save') }}</button>
    </x-slot:actions>

    <div x-data="homepageManager(@js($config))" x-effect="dirty && $dispatch('homepage-dirty')" x-on:beforeunload.window="warn($event)"
        class="flex flex-col items-start gap-6 xl:flex-row">
        <form id="homepage" method="POST" action="{{ route('admin.homepage.save') }}" x-on:submit="dirty = false" class="w-full min-w-0 flex-1">
            @csrf @method('PUT')

            @if ($errors->any())
                <x-admin.alert type="error" class="mb-3">{{ $errors->first() }}</x-admin.alert>
            @endif

            @if ($rows === [])
                <x-admin.card flush><x-admin.empty-state icon="home" :title="__('homepage.empty')" /></x-admin.card>
            @endif

            <ul x-ref="list" class="flex flex-col gap-2.5">
                @foreach ($rows as $row)
                    @php $me = 'find('.$row['id'].')'; @endphp
                    <li data-id="{{ $row['id'] }}" x-bind:draggable="grabbed === {{ $row['id'] }}" x-on:dragstart="dragStart($event)" x-on:dragover="dragOver($event)" x-on:dragend="dragEnd()" x-on:drop.prevent
                        class="rounded-xl border-2 bg-white px-[15px] py-[13px]"
                        x-bind:class="{ 'border-brand shadow-[0_8px_24px_rgba(11,79,108,0.10)]': open === {{ $row['id'] }}, 'border-transparent ring-1 ring-neutral-200 ring-inset': open !== {{ $row['id'] }}, 'opacity-[.85]': ! {{ $me }}.active }">
                        <input type="hidden" name="sections[]" value="{{ $row['id'] }}">
                        <template x-for="pin in {{ $me }}.pins" x-bind:key="pin.position">
                            <span hidden>
                                <input type="hidden" x-bind:name="`pins[{{ $row['id'] }}][${pin.position}][position]`" x-bind:value="pin.position">
                                <input type="hidden" x-bind:name="`pins[{{ $row['id'] }}][${pin.position}][news_id]`" x-bind:value="pin.news_id">
                                <input type="hidden" x-bind:name="`pins[{{ $row['id'] }}][${pin.position}][expires_at]`" x-bind:value="pin.expires_at ?? ''">
                            </span>
                        </template>
                        <div class="flex items-center gap-2.5 sm:gap-3.5">
                            <button type="button" aria-label="{{ __('homepage.grip', ['name' => $row['title']]) }}"
                                x-on:mousedown="grabbed = {{ $row['id'] }}" x-on:mouseup="grabbed = null"
                                x-on:keydown.up.prevent="move($el.closest('li'), -1); $nextTick(() => $el.focus())"
                                x-on:keydown.down.prevent="move($el.closest('li'), 1); $nextTick(() => $el.focus())"
                                class="cursor-grab text-lg tracking-[-2px] text-[#c0c6cf] max-md:hidden" >⋮⋮</button>
                            <span class="flex flex-col md:hidden">
                                <button type="button" x-on:click="move($el.closest('li'), -1)" class="p-0.5 text-neutral-500"><x-admin.icon name="up" class="size-4!" /><span class="sr-only">{{ __('categories.move_up', ['name' => $row['title']]) }}</span></button>
                                <button type="button" x-on:click="move($el.closest('li'), 1)" class="p-0.5 text-neutral-500"><x-admin.icon name="down" class="size-4!" /><span class="sr-only">{{ __('categories.move_down', ['name' => $row['title']]) }}</span></button>
                            </span>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-[9px] text-xs font-extrabold {{ $tones[$row['type']] }}" aria-hidden="true">{{ $row['badge'] }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold">{{ $row['title'] }}</p>
                                <p class="text-[13px] text-neutral-500">{{ $row['description'] }}</p>
                            </div>
                            <input type="checkbox" role="switch" class="switch shrink-0" name="active[]" value="{{ $row['id'] }}" aria-label="{{ __('homepage.switch', ['name' => $row['title']]) }}"
                                @checked($row['active']) x-on:change="{{ $me }}.active = $el.checked; changed()">
                            <button type="button" x-on:click="toggle({{ $row['id'] }})" x-bind:aria-expanded="open === {{ $row['id'] }}"
                                class="h-[34px] shrink-0 cursor-pointer rounded-lg border px-3 font-semibold"
                                x-bind:class="open === {{ $row['id'] }} ? 'border-brand bg-brand text-white' : 'border-neutral-200 bg-white'"
                                x-text="open === {{ $row['id'] }} ? @js(__('homepage.close')) : @js(__('homepage.edit'))">{{ __('homepage.edit') }}</button>
                        </div>

                        <div x-cloak x-show="open === {{ $row['id'] }}" class="mt-3 flex flex-col gap-2 rounded-[10px] bg-slate-50 p-3">
                            @if ($row['pinnable'])
                                <template x-for="slot in slots({{ $me }})" x-bind:key="slot.position">
                                    <div class="flex items-center gap-2.5 rounded-[9px] border px-2.5 py-2"
                                        x-bind:class="slot.pin ? 'border-neutral-200 bg-white' : 'border-dashed border-slate-300 text-neutral-500'">
                                        <b class="w-[18px] shrink-0" x-bind:class="slot.pin && 'text-brand'" x-text="slot.position"></b>
                                        <template x-if="slot.pin && slot.pin.thumb"><img x-bind:src="slot.pin.thumb" alt="" width="48" height="32" class="h-8 w-12 shrink-0 rounded-md object-cover"></template>
                                        <template x-if="slot.pin">
                                            <div class="flex min-w-0 flex-1 flex-wrap items-center gap-x-2.5">
                                                <span class="min-w-0 flex-1 truncate font-bn font-semibold max-sm:basis-full" x-text="slot.pin.title"></span>
                                                <span class="text-xs font-semibold text-amber-700" x-text="@js(__('homepage.pinned')) + ' · ' + pinNote(slot.pin)"></span>
                                            </div>
                                        </template>
                                        <template x-if="slot.pin">
                                            <button type="button" x-on:click="unpin({{ $me }}, slot.position)" aria-label="{{ __('homepage.unpin') }}" class="cursor-pointer px-1 text-base text-neutral-500 hover:text-red-700">×</button>
                                        </template>
                                        <template x-if="! slot.pin">
                                            <div class="flex min-w-0 flex-1 items-center justify-between gap-2.5">
                                                <span class="min-w-0 truncate" x-text="{{ $me }}.automatic"></span>
                                                <button type="button" x-on:click="askPin({{ $me }}, slot.position)" class="shrink-0 cursor-pointer font-semibold text-brand">{{ __('homepage.pin_one') }}</button>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            @endif
                            <a href="{{ route('admin.homepage.edit', $row['id']) }}" class="self-start px-1 text-[13px] font-semibold text-brand">{{ __('homepage.settings') }} →</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </form>

        <aside class="card w-full shrink-0 p-[18px] xl:sticky xl:top-6 xl:w-[320px] 2xl:w-[340px]">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">{{ __('homepage.preview') }}</h2>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="text-[13px] font-semibold text-brand">{{ __('homepage.open_site') }}</a>
            </div>
            <div class="mt-3.5 flex flex-col gap-2 rounded-[10px] border border-neutral-200 bg-[#fcfcfd] p-3" aria-hidden="true">
                <div class="h-2.5 w-[46%] rounded-[3px] bg-gray-900"></div>
                <div class="h-1.5 rounded-[3px] bg-neutral-200"></div>
                <template x-for="group in preview" x-bind:key="group.key">
                    <div class="rounded" x-bind:class="group.parts.includes(open) && 'outline-2 outline-offset-3 outline-brand'">
                        <template x-if="group.kind === 'breaking'"><div class="h-3.5 rounded-[3px] bg-red-100"></div></template>
                        <template x-if="group.kind === 'lead'">
                            <div>
                                @if ($shape === 'classic')
                                    <div class="grid grid-cols-[2fr_1fr_1fr] gap-1.5">
                                        <div class="h-[88px] rounded bg-[#cfe2ea]"></div>
                                        <div class="flex flex-col gap-1.5"><div class="h-[41px] rounded bg-neutral-200"></div><div class="h-[41px] rounded bg-neutral-200"></div></div>
                                        <div class="flex flex-col gap-1">@for ($i = 0; $i < 5; $i++)<div class="h-2 rounded-sm bg-neutral-200"></div>@endfor</div>
                                    </div>
                                @elseif ($shape === 'magazine')
                                    <div class="h-16 rounded bg-[#cfe2ea]"></div>
                                    <div class="mt-1.5 grid grid-cols-3 gap-1.5">@for ($i = 0; $i < 3; $i++)<div class="h-8 rounded bg-neutral-200"></div>@endfor</div>
                                @else
                                    <div class="grid grid-cols-[2fr_1fr] gap-1.5">
                                        <div class="h-[72px] rounded bg-[#cfe2ea]"></div>
                                        <div class="flex flex-col gap-1">@for ($i = 0; $i < 5; $i++)<div class="h-2.5 rounded-sm bg-neutral-200"></div>@endfor</div>
                                    </div>
                                    <div class="mt-1.5 grid grid-cols-4 gap-1.5">@for ($i = 0; $i < 4; $i++)<div class="h-7 rounded bg-neutral-200"></div>@endfor</div>
                                @endif
                            </div>
                        </template>
                        <template x-if="['latest', 'most_read'].includes(group.kind)">
                            <div class="flex flex-col gap-1"><div class="h-2.5 rounded-sm bg-neutral-200"></div><div class="h-2.5 rounded-sm bg-neutral-200"></div><div class="h-2.5 rounded-sm bg-neutral-200"></div></div>
                        </template>
                        <template x-if="group.kind === 'big-left'">
                            <div class="grid grid-cols-[1.2fr_1fr] gap-1.5">
                                <div class="h-[60px] rounded bg-blue-100"></div>
                                <div class="flex flex-col gap-1">@for ($i = 0; $i < 3; $i++)<div class="h-3 rounded-sm bg-neutral-200"></div>@endfor</div>
                            </div>
                        </template>
                        <template x-if="['grid', 'opinion'].includes(group.kind)">
                            <div class="grid grid-cols-4 gap-1.5">@for ($i = 0; $i < 4; $i++)<div class="h-[34px] rounded bg-blue-100"></div>@endfor</div>
                        </template>
                        <template x-if="group.kind === 'columns'">
                            <div class="grid grid-cols-3 gap-1.5">
                                <template x-for="part in [0, 1, 2]" x-bind:key="part"><div class="h-[46px] rounded" x-bind:class="part < group.parts.length ? 'bg-blue-100' : 'bg-neutral-200'"></div></template>
                            </div>
                        </template>
                        <template x-if="group.kind === 'banner'"><div class="h-4 rounded-[3px] bg-purple-100"></div></template>
                        <template x-if="['video', 'photo'].includes(group.kind)"><div class="h-10 rounded bg-gray-900"></div></template>
                    </div>
                </template>
            </div>
            <p class="mt-3 text-[13px] leading-normal text-neutral-500">{{ __('homepage.preview_note') }}</p>
        </aside>

        <dialog x-ref="dialog" x-on:click.self="$el.close()" aria-label="{{ __('homepage.pin_one') }}"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-[14px] p-5 shadow-xl backdrop:bg-neutral-900/50">
            <label for="pin-search" class="field-label">{{ __('homepage.search_news') }}</label>
            <input id="pin-search" type="search" x-model="pin.term" x-on:input.debounce.250ms="search()" x-on:keydown.enter.prevent autocomplete="off" class="form-control mt-1.5">
            <p class="field-label mt-3">{{ __('homepage.how_long') }}</p>
            <div class="segmented mt-1.5 flex!" role="group" aria-label="{{ __('homepage.how_long') }}">
                @foreach (__('homepage.hours') as $hours => $text)
                    <button type="button" class="flex-1" x-on:click="pin.hours = {{ $hours }}" x-bind:aria-pressed="pin.hours === {{ $hours }}">{{ $text }}</button>
                @endforeach
            </div>
            <ul class="mt-3 max-h-64 divide-y divide-rule overflow-y-auto">
                <template x-for="story in pin.results" x-bind:key="story.id">
                    <li><button type="button" x-on:click="choose(story)" x-text="story.title" class="w-full cursor-pointer py-2.5 text-left font-bn font-semibold hover:text-brand"></button></li>
                </template>
                <li x-show="pin.results.length === 0" class="py-3 text-neutral-500">{{ __('news.related_none') }}</li>
            </ul>
            <div class="mt-4 flex justify-end"><x-admin.button type="button" variant="secondary" x-on:click="$refs.dialog.close()">{{ __('common.cancel') }}</x-admin.button></div>
        </dialog>
    </div>

    <x-admin.modal name="add-section" :title="__('homepage.choose_type')">
        <ul class="divide-y divide-rule">
            @foreach ($types as $value => $text)
                <li>
                    <a href="{{ route('admin.homepage.create', ['type' => $value]) }}" class="block py-2.5 hover:text-brand">
                        <span class="block font-semibold">{{ $text }}</span>
                        <span class="block text-[13px] text-neutral-500">{{ __('homepage.help.'.$value) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </x-admin.modal>
</x-admin.layout>
