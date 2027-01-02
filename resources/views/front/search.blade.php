<x-layouts.site :title="$term === '' ? __('site.search') : __('site.results_for', ['term' => $term])" noindex>
    <div class="wrap">
        <div class="chead">
            <x-site.breadcrumbs :items="[__('site.search') => null]" />
            <h1>{{ __('site.search') }}</h1>
        </div>

        <form action="{{ route('search') }}" method="get" role="search" class="searchform">
            <label for="q" class="sr-only">{{ __('site.search_label') }}</label>
            <input type="search" name="q" id="q" value="{{ $term }}" placeholder="{{ __('site.search_label') }}" maxlength="100" required>
            <button type="submit" class="btn">{{ __('site.search_button') }}</button>
        </form>

        @if ($news)
            <x-news.listing :news="$news" :empty="__('site.no_results')" />
        @else
            <p class="muted py-10">{{ __('site.search_hint') }}</p>
        @endif
    </div>
</x-layouts.site>
