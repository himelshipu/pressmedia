<x-layouts.site :title="__('site.reporters')">
    <div class="wrap">
        <div class="chead">
            <x-site.breadcrumbs :items="[__('site.reporters') => null]" />
            <h1>{{ __('site.reporters') }}</h1>
        </div>

        <ul class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($reporters as $reporter)
                <li class="rep linked mt-0!">
                    <x-news.avatar :reporter="$reporter" :size="76" />
                    <div class="who">
                        <h2><a href="{{ route('reporter', [$reporter->id, $reporter->slug]) }}" class="stretch">{{ $reporter->name }}</a></h2>
                        <div class="muted small">{{ $reporter->designation }}</div>
                    </div>
                </li>
            @empty
                <li class="muted">{{ __('site.no_reporters') }}</li>
            @endforelse
        </ul>
        <x-site.pager :paginator="$reporters" />
    </div>
</x-layouts.site>
