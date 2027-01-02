@props(['name', 'label', 'value' => null])
{{-- The story text: toolbar, writing surface, and the dialog for links, videos and related news. --}}
@php
    $config = [
        'upload' => route('admin.media.store'),
        'suggest' => route('admin.news.suggest'),
        'failed' => __('common.save_failed'),
        'badLink' => __('news.youtube_bad'),
    ];
    $button = 'flex h-[34px] min-w-8 shrink-0 cursor-pointer items-center justify-center gap-1.5 rounded-md px-1 hover:bg-neutral-100 aria-pressed:bg-neutral-950 aria-pressed:text-white';
    $tools = [
        'bold' => ['B', 'font-extrabold'],
        'italic' => ['I', 'italic font-semibold'],
        'h2' => ['H2', 'font-bold'],
        'blockquote' => ['“', 'text-lg font-extrabold'],
        'bulletList' => ['list', ''],
        'link' => ['link', ''],
    ];
    $inserts = ['image' => ['image', __('news.picture')], 'youtube' => ['video', __('news.youtube')], 'related' => ['related', __('news.related_news')]];
    $more = ['h3', 'underline', 'orderedList', 'undo', 'redo'];
@endphp
<div x-data="editor(@js($config))">
    <div role="toolbar" aria-label="{{ __('news.formatting') }}"
        class="sticky top-[69px] z-10 mt-[18px] mb-2 flex flex-wrap items-center gap-0.5 rounded-[10px] border border-neutral-200 bg-[#fafafb] p-1.5">
        @foreach ($tools as $command => [$symbol, $look])
            <button type="button" x-on:click="run('{{ $command }}')" title="{{ __('news.tools.'.$command) }}" aria-label="{{ __('news.tools.'.$command) }}"
                x-bind:aria-pressed="active.{{ $command }} ?? false" class="{{ $button }} {{ $look }}">
                @if (in_array($symbol, ['list', 'link'], true)) <x-admin.icon :name="$symbol" class="size-4!" /> @else {{ $symbol }} @endif
            </button>
        @endforeach
        <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape="open = false">
            <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open" aria-label="{{ __('news.more_tools') }}" title="{{ __('news.more_tools') }}" class="{{ $button }}">
                <x-admin.icon name="more" class="size-4!" />
            </button>
            <div x-cloak x-show="open" class="pop absolute! top-full left-0 z-20 mt-1 w-48">
                @foreach ($more as $command)
                    <button type="button" x-on:click="run('{{ $command }}'); open = false" x-bind:aria-pressed="active.{{ $command }} ?? false" class="pop-option w-full aria-pressed:font-bold">{{ __('news.tools.'.$command) }}</button>
                @endforeach
            </div>
        </div>
        <span class="mx-1 h-5 w-px bg-neutral-200" aria-hidden="true"></span>
        @foreach ($inserts as $command => [$icon, $text])
            <button type="button" x-on:click="run('{{ $command }}')" class="{{ $button }} px-2!" aria-label="{{ $text }}">
                <x-admin.icon :name="$icon" class="size-4!" /><span class="max-sm:sr-only">{{ $text }}</span>
            </button>
        @endforeach
        <button type="button" x-on:click="run('bijoy')" title="{{ __('news.tools.bijoy') }}"
            class="ml-auto cursor-pointer rounded-md bg-emerald-50 px-1.5 py-1 text-xs font-semibold text-emerald-700">{{ __('news.bijoy_on') }}</button>
    </div>

    <p class="sr-only" id="{{ $name }}-label">{{ $label }}</p>
    <div x-ref="surface" class="editor-content" style="--placeholder: '{{ __('news.body_placeholder') }}'"></div>
    <textarea name="{{ $name }}" x-ref="field" class="hidden" aria-labelledby="{{ $name }}-label">{{ old($name, $value) }}</textarea>
    <p x-cloak x-show="error" x-text="error" role="alert" class="mt-1.5 text-[13px] text-red-700"></p>
    @error($name) <p class="mt-1.5 text-[13px] text-red-700">{{ $message }}</p> @enderror

    <div x-cloak x-show="slash" x-ref="slash" x-on:click.outside="slash = null" x-on:keydown.escape.prevent.stop="closeSlash()"
        x-on:keydown.down.prevent="$event.target.nextElementSibling?.focus()" x-on:keydown.up.prevent="$event.target.previousElementSibling?.focus()"
        x-bind:style="slash && `top:${slash.top}px;left:${slash.left}px`" class="pop fixed! z-30 w-52" role="menu" aria-label="{{ __('news.insert') }}">
        @foreach (['image' => __('news.picture'), 'quote' => __('news.quote'), 'youtube' => __('news.youtube'), 'related' => __('news.related_news')] as $command => $text)
            <button type="button" role="menuitem" x-on:click="run('{{ $command }}')" class="pop-option w-full">{{ $text }}</button>
        @endforeach
    </div>

    <dialog x-ref="dialog" x-on:input.stop x-on:change.stop x-on:click.self="$el.close()" aria-label="{{ __('news.insert') }}"
        class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-[14px] p-5 shadow-xl backdrop:bg-neutral-900/50">
        <label for="{{ $name }}-ask" class="field-label"
            x-text="ask.mode === 'link' ? @js(__('news.link_title')) : (ask.mode === 'youtube' ? @js(__('news.youtube_title')) : @js(__('news.related_title')))"></label>
        <input id="{{ $name }}-ask" type="text" x-model="ask.value" x-on:input.debounce.250ms="ask.mode === 'related' && find()"
            x-on:keydown.enter.prevent.stop="confirm()" autocomplete="off" class="form-control mt-1.5">
        <p x-cloak x-show="ask.problem" x-text="ask.problem" role="alert" class="mt-1.5 text-[13px] text-red-700"></p>
        <ul x-cloak x-show="ask.mode === 'related'" class="mt-3 max-h-64 divide-y divide-rule overflow-y-auto">
            <template x-for="story in ask.results" x-bind:key="story.id">
                <li><button type="button" x-on:click="pick(story)" x-text="story.title" class="w-full cursor-pointer py-2.5 text-left font-bn font-semibold hover:text-brand"></button></li>
            </template>
            <li x-show="ask.results.length === 0" class="py-3 text-neutral-500">{{ __('news.related_none') }}</li>
        </ul>
        <div class="mt-4 flex justify-end gap-2">
            <x-admin.button type="button" variant="secondary" x-on:click="$refs.dialog.close()">{{ __('common.cancel') }}</x-admin.button>
            <x-admin.button type="button" x-show="ask.mode !== 'related'" x-on:click="confirm()">{{ __('news.insert') }}</x-admin.button>
        </div>
    </dialog>
</div>
