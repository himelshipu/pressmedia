@props(['menu', 'pages'])
@php $heading = 'mb-3 font-semibold text-white'; @endphp
<footer class="mt-14 bg-gray-900 text-gray-300 dark:border-t dark:border-neutral-800">
    <div class="shell grid gap-10 py-10 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr]">
        <div class="space-y-1.5 text-sm">
            <x-site.logo class="mb-2 text-3xl text-white [&>span]:text-sky-300" />
            @if ($editor = setting('editor_name'))
                <p>{{ __('site.editor') }}: {{ $editor }}</p>
            @endif
            @if ($publisher = setting('publisher_name'))
                <p>{{ __('site.publisher') }}: {{ $publisher }}</p>
            @endif
            @if ($address = setting('contact_address'))
                <p>{{ $address }}</p>
            @endif
            @if ($phone = setting('contact_phone'))
                <p>{{ __('site.phone') }}: {{ $phone }}</p>
            @endif
        </div>

        <nav aria-label="{{ __('site.sections') }}">
            <p class="{{ $heading }}">{{ __('site.sections') }}</p>
            <ul class="space-y-2 text-sm">
                @foreach ($menu->take(6) as $category)
                    <li><a href="{{ route('category', $category->slug) }}" class="hover:text-white">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav aria-label="{{ __('site.more') }}">
            <p class="{{ $heading }}">{{ __('site.more') }}</p>
            <ul class="space-y-2 text-sm">
                @feature('reporters_page')
                    <li><a href="{{ route('reporters') }}" class="hover:text-white">{{ __('site.reporters') }}</a></li>
                @endfeature
                <li><a href="{{ route('archive') }}" class="hover:text-white">{{ __('site.archive') }}</a></li>
            </ul>
        </nav>

        @if ($pages->isNotEmpty())
            <nav aria-label="{{ __('site.about') }}">
                <p class="{{ $heading }}">{{ __('site.about') }}</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($pages as $page)
                        <li><a href="{{ route('page', $page->slug) }}" class="hover:text-white">{{ $page->title }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif
    </div>
    <div class="border-t border-white/10">
        <div class="shell flex flex-wrap justify-between gap-2 py-4 text-sm text-gray-400">
            <p>© {{ \App\Support\BanglaDate::digits(now()->year) }} {{ site_name() }} · {{ __('site.rights') }}</p>
            <p>{{ __('site.powered') }}</p>
        </div>
    </div>
</footer>
