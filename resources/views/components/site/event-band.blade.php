@props(['event', 'title' => null])
<div class="event" @if ($event->color) style="background: {{ $event->color }}" @endif>
    <a href="{{ route('event', $event->slug) }}" class="wrap">
        <span class="chip">{{ __('site.special_event') }}</span>
        <h2>{{ $title ?? $event->name }}</h2>
        <span class="desc">{{ $event->description ?: __('site.all_in_one') }} →</span>
    </a>
</div>
