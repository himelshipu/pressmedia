{{-- Today's prayer times, folded away until asked for. --}}
@php
    $times = \App\Support\Prayer\PrayerTimes::today();
    $city = __('site.cities.'.\App\Support\Prayer\PrayerTimes::city());
@endphp
<details {{ $attributes->class('prayer') }} x-data x-on:click.outside="$el.open = false" x-on:keydown.escape="$el.open = false">
    <summary>{{ __('site.prayer_times') }}</summary>
    <div class="box">
        <p>{{ $city }} · {{ __('site.approximate') }}</p>
        <dl>
            @foreach ($times as $name => $time)
                <div><dt>{{ __('site.prayers.'.$name) }}</dt><dd>{{ \App\Support\BanglaDate::digits($time->format('g:i')) }}</dd></div>
            @endforeach
        </dl>
    </div>
</details>
