<x-layouts.site :title="__('site.reporters')">
    <div class="shell py-6">
        <x-site.breadcrumbs :items="[__('site.reporters') => null]" />
        <h1 class="mt-1 mb-6 font-serif text-4xl font-bold">{{ __('site.reporters') }}</h1>

        <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($reporters as $reporter)
                <li class="group relative flex items-center gap-4 rounded-lg border border-neutral-200 p-4 hover:border-brand-ink dark:border-neutral-800">
                    <x-news.avatar :reporter="$reporter" :size="56" />
                    <div class="min-w-0">
                        <h2 class="headline text-lg"><a href="{{ route('reporter', [$reporter->id, $reporter->slug]) }}" class="after:absolute after:inset-0">{{ $reporter->name }}</a></h2>
                        <p class="text-sm text-neutral-500">{{ $reporter->designation }}</p>
                    </div>
                </li>
            @empty
                <li class="text-neutral-500">{{ __('site.no_reporters') }}</li>
            @endforelse
        </ul>
        <x-site.pager :paginator="$reporters" />
    </div>
</x-layouts.site>
