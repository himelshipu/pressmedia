@props(['menu', 'pages', 'event' => null])
@php
    $social = array_filter([
        'Facebook' => [setting('facebook_url'), 'f'],
        'YouTube' => [setting('youtube_url'), '▶'],
        'X' => [setting('x_url'), '𝕏'],
        'Instagram' => [setting('instagram_url'), '◎'],
    ], fn (array $link) => (bool) $link[0]);
@endphp
<footer class="foot">
    <div class="wrap">
        <div class="cols">
            <div>
                <x-site.logo />
                @if ($words = setting('footer_text'))
                    <p class="about">{{ $words }}</p>
                @endif
                <p class="about">
                    @if ($editor = setting('editor_name')) {{ __('site.editor') }}: {{ $editor }}<br> @endif
                    @if ($publisher = setting('publisher_name')) {{ __('site.publisher') }}: {{ $publisher }}<br> @endif
                    {{ setting('contact_address') }}
                    @if ($phone = setting('contact_phone')) @if (setting('contact_address')) · @endif {{ __('site.phone') }}: {{ $phone }} @endif
                </p>
                @if ($social)
                    <div class="soc">
                        @foreach ($social as $name => [$href, $symbol])
                            <a href="{{ $href }}" target="_blank" rel="noopener me" aria-label="{{ $name }}">{{ $symbol }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            <nav aria-label="{{ __('site.sections') }}">
                <h2>{{ __('site.sections') }}</h2>
                <ul>
                    @foreach ($menu->whereNotNull('id')->take(5) as $category)
                        <li><a href="{{ $category['url'] }}">{{ $category['name'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav aria-label="{{ __('site.more') }}">
                <h2>{{ __('site.more') }}</h2>
                <ul>
                    @feature('reporters_page')
                        <li><a href="{{ route('reporters') }}">{{ __('site.reporters') }}</a></li>
                    @endfeature
                    <li><a href="{{ route('archive') }}">{{ __('site.archive') }}</a></li>
                    @feature('video')
                        <li><a href="{{ route('videos') }}">{{ __('site.videos') }}</a></li>
                    @endfeature
                    @feature('photos')
                        <li><a href="{{ route('photos') }}">{{ __('site.photos') }}</a></li>
                    @endfeature
                    @if ($event)
                        <li><a href="{{ route('event', $event->slug) }}">{{ __('site.events') }}</a></li>
                    @endif
                </ul>
            </nav>

            @if ($pages->isNotEmpty())
                <nav aria-label="{{ __('site.about') }}">
                    <h2>{{ __('site.about') }}</h2>
                    <ul>
                        @foreach ($pages as $page)
                            <li><a href="{{ route('page', $page->slug) }}">{{ $page->title }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>
        <div class="bottom">
            <span>© {{ \App\Support\BanglaDate::digits(now()->year) }} {{ site_name() }} · {{ __('site.rights') }}</span>
            <span>{{ __('site.powered') }}</span>
        </div>
    </div>
</footer>
