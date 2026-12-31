@props(['url', 'title'])
@php
    $link = rawurlencode($url);
    $text = rawurlencode($title);
    $targets = [
        'Facebook' => ['https://www.facebook.com/sharer/sharer.php?u='.$link, 'f'],
        'X' => ["https://x.com/intent/post?url={$link}&text={$text}", '𝕏'],
        'WhatsApp' => ['https://wa.me/?text='.$text.'%20'.$link, 'W'],
        'Email' => ["mailto:?subject={$text}&body={$link}", '✉'],
    ];
    $button = 'flex size-9 items-center justify-center rounded-full border border-neutral-200 text-sm font-semibold hover:border-brand-ink hover:text-brand-ink dark:border-neutral-700';
@endphp
<div x-data="share(@js($url), @js($title))" {{ $attributes->class('flex items-center gap-2') }}>
    @foreach ($targets as $name => [$href, $symbol])
        <a href="{{ $href }}" target="_blank" rel="noopener" class="{{ $button }}" aria-label="{{ __('site.share_on', ['name' => $name]) }}">{{ $symbol }}</a>
    @endforeach
    <button type="button" x-on:click="copy()" class="{{ $button }}" aria-label="{{ __('site.copy_link') }}">
        <span x-show="! copied">⧉</span><span x-cloak x-show="copied">✓</span>
    </button>
    <span role="status" class="sr-only" x-text="copied ? @js(__('site.copied')) : ''"></span>
</div>
