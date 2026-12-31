{{-- The numbered headlines themselves. --}}
@props(['items', 'time' => false])
<ol {{ $attributes->class('list-num') }}>
    @foreach ($items as $item)
        <li class="linked">
            <span class="n" aria-hidden="true">{{ \App\Support\BanglaDate::digits($loop->iteration) }}</span>
            <div>
                <h3><a href="{{ $item->url() }}" class="stretch">{{ $item->title }}</a></h3>
                @if ($time)
                    <div class="time">{{ \App\Support\BanglaDate::ago($item->published_at) }}</div>
                @endif
            </div>
        </li>
    @endforeach
</ol>
