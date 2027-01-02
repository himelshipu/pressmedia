@props(['name', 'label', 'value' => null])
@php
    $config = [
        'upload' => route('admin.media.store'),
        'suggest' => route('admin.tags.suggest'),
        'linkPrompt' => __('news.link_prompt'),
        'failed' => __('common.save_failed'),
    ];
    // "|" starts a new group.
    $tools = ['bold' => 'B', 'italic' => 'I', 'underline' => 'U', '|1', 'h2' => 'H2', 'h3' => 'H3', 'bulletList' => '•', 'orderedList' => '1.', 'blockquote' => '❝', '|2', 'link' => null, 'image' => null, '|3', 'undo' => '↶', 'redo' => '↷', '|4', 'bijoy' => 'অ'];
@endphp
<div x-data="editor(@js($config))">
    <div role="toolbar" aria-label="{{ __('news.formatting') }}"
        class="sticky top-14 z-10 -mx-4 flex items-center gap-0.5 overflow-x-auto border-y border-neutral-200 bg-white px-4 py-1 sm:mx-0 sm:px-0">
        @foreach ($tools as $command => $symbol)
            @if (is_int($command))
                <span class="mx-1.5 h-4 w-px shrink-0 bg-neutral-200" aria-hidden="true"></span>
            @else
                <button type="button" x-on:click="run('{{ $command }}')" title="{{ __('news.tools.'.$command) }}"
                    aria-label="{{ __('news.tools.'.$command) }}" x-bind:aria-pressed="active.{{ $command }} ?? false"
                    class="flex h-9 min-w-9 shrink-0 items-center justify-center rounded px-2 text-sm font-semibold text-neutral-600 hover:bg-neutral-100 aria-pressed:bg-neutral-900 aria-pressed:text-white">
                    @if ($symbol === null) <x-admin.icon :name="$command" class="size-4!" /> @else {{ $symbol }} @endif
                </button>
            @endif
        @endforeach
    </div>
    <p class="sr-only" id="{{ $name }}-label">{{ $label }}</p>
    <div x-ref="surface" class="editor-content" style="--placeholder: '{{ __('news.body_placeholder') }}'"></div>
    <textarea name="{{ $name }}" x-ref="field" class="hidden" aria-labelledby="{{ $name }}-label">{{ old($name, $value) }}</textarea>
    <p x-cloak x-show="error" x-text="error" role="alert" class="mt-1.5 text-sm text-red-600"></p>
    @error($name) <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
