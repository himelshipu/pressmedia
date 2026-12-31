{{-- Reporters with how much each has written. --}}
@props(['reporters', 'title', 'designation' => true])
@if ($reporters->isNotEmpty())
    <section {{ $attributes }}>
        <div class="tabs"><h2 class="on">{{ $title }}</h2></div>
        <ul class="stack people">
            @foreach ($reporters as $reporter)
                <li class="linked">
                    <x-news.avatar :reporter="$reporter" />
                    <div>
                        <h3><a href="{{ route('reporter', [$reporter->id, $reporter->slug]) }}" class="stretch">{{ $reporter->name }}</a></h3>
                        <div class="time">
                            @if ($designation && $reporter->designation) {{ $reporter->designation }} · @endif
                            {{ __('site.report_count', ['count' => \App\Support\BanglaDate::digits((int) $reporter->news_count)]) }}
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endif
