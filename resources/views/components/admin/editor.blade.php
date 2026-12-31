@props(['name', 'label', 'value' => null])
@php
    $config = [
        'upload' => route('admin.media.store'),
        'suggest' => route('admin.tags.suggest'),
        'linkPrompt' => __('news.link_prompt'),
        'failed' => __('common.save_failed'),
    ];
@endphp
<div x-data="editor(@js($config))">
    <p class="text-sm font-medium text-neutral-700" id="{{ $name }}-label">{{ $label }}</p>
    <div class="mt-1.5 rounded-lg border bg-white shadow-xs {{ $errors->has($name) ? 'border-red-500' : 'border-neutral-300' }}">
        <div role="toolbar" aria-label="{{ __('news.formatting') }}" class="sticky top-16 z-10 flex flex-wrap gap-0.5 rounded-t-lg border-b border-neutral-200 bg-neutral-50 p-1.5">
            @foreach (['bold' => 'B', 'italic' => 'I', 'underline' => 'U', 'h2' => 'H2', 'h3' => 'H3', 'bulletList' => '•', 'orderedList' => '1.', 'blockquote' => '❝', 'link' => '🔗', 'image' => null, 'undo' => '↶', 'redo' => '↷', 'bijoy' => 'অ'] as $command => $symbol)
                <button type="button" x-on:click="run('{{ $command }}')" title="{{ __('news.tools.'.$command) }}"
                    aria-label="{{ __('news.tools.'.$command) }}" x-bind:aria-pressed="active.{{ $command }} ?? false"
                    class="flex h-9 min-w-9 items-center justify-center rounded px-2 text-sm font-semibold hover:bg-neutral-200 aria-pressed:bg-neutral-900 aria-pressed:text-white">
                    @if ($symbol === null) <x-admin.icon name="image" class="size-4!" /> @else {{ $symbol }} @endif
                </button>
            @endforeach
        </div>
        <div x-ref="surface" class="editor-content"></div>
    </div>
    <textarea name="{{ $name }}" x-ref="field" class="hidden" aria-labelledby="{{ $name }}-label">{{ old($name, $value) }}</textarea>
    <p x-cloak x-show="error" x-text="error" role="alert" class="mt-1.5 text-sm text-red-600"></p>
    @error($name) <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
