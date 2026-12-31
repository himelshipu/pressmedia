@props(['url', 'title'])
@php
    $link = rawurlencode($url);
    $text = rawurlencode($title);
    $targets = [
        'Facebook' => ['https://www.facebook.com/sharer/sharer.php?u='.$link, 'f'],
        'X' => ["https://x.com/intent/post?url={$link}&text={$text}", '𝕏'],
        'LinkedIn' => ['https://www.linkedin.com/sharing/share-offsite/?url='.$link, 'in'],
        'Email' => ["mailto:?subject={$text}&body={$link}", '✉'],
    ];
@endphp
<div x-data="share(@js($url), @js($title))" {{ $attributes->class('share') }}>
    <div class="fsz">
        <button type="button" x-on:click="$store.reader.resize(-1)" aria-label="{{ __('site.smaller_text') }}">{{ __('site.less_letter') }}</button>
        <button type="button" x-on:click="$store.reader.resize(1)" aria-label="{{ __('site.larger_text') }}">{{ __('site.large_letter') }}</button>
    </div>
    @foreach ($targets as $name => [$href, $symbol])
        <a href="{{ $href }}" target="_blank" rel="noopener" aria-label="{{ __('site.share_on', ['name' => $name]) }}">{{ $symbol }}</a>
    @endforeach
    <button type="button" x-on:click="copy()" aria-label="{{ __('site.copy_link') }}">
        <span x-show="! copied">⧉</span><span x-cloak x-show="copied">✓</span>
    </button>
    <span role="status" class="sr-only" x-text="copied ? @js(__('site.copied')) : ''"></span>
</div>
