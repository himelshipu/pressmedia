{{-- Rows of headlines, with or without pictures. --}}
@props(['items', 'images' => true, 'time' => false])
<ul {{ $attributes->class('stack') }}>
    @foreach ($items as $item)
        <li class="linked">
            @if ($images)
                <x-news.image :media="$item->thumbnail" :alt="$item->title" :width="150" ratio="4/3" :seed="$item->id" />
            @endif
            <div>
                <h3><a href="{{ $item->url() }}" class="stretch">{{ $item->title }}</a></h3>
                @if ($time)
                    <x-news.meta :news="$item" />
                @endif
            </div>
        </li>
    @endforeach
</ul>
