@props(['items'])
@if ($items->isNotEmpty())
    <div class="ticker">
        <div class="wrap">
            <span class="blabel"><span class="dot"></span>{{ __('site.breaking') }}</span>
            <div class="ticker-view">
                {{-- Two copies scroll by half the width, so the line never ends. --}}
                <div class="ticker-track flex w-max" style="--ticker-duration: {{ max(20, $items->count() * 12) }}s">
                    @foreach ([false, true] as $copy)
                        <ul class="flex" @if ($copy) aria-hidden="true" @endif>
                            @foreach ($items as $item)
                                <li>
                                    <a href="{{ $item->url() }}" @if ($copy) tabindex="-1" @endif>{{ $item->title }}</a>
                                    <span class="sep" aria-hidden="true">●</span>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
