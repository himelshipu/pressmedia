<x-admin.layout :title="__('news.title')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.news.create')">+ {{ __('news.new') }}</x-admin.button>
    </x-slot:actions>

    <form method="GET" role="search" class="mb-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-[1fr_12rem_10rem_11rem_auto]">
        <input type="search" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="{{ __('news.search') }}" aria-label="{{ __('news.search') }}">
        <select name="category" class="form-control" aria-label="{{ __('news.category') }}">
            <option value="">{{ __('news.all_categories') }}</option>
            @foreach ($categories as $id => $name)
                <option value="{{ $id }}" @selected($filters['category'] === $id)>{{ $name }}</option>
            @endforeach
        </select>
        <select name="status" class="form-control" aria-label="{{ __('news.status') }}">
            <option value="">{{ __('news.all_statuses') }}</option>
            @foreach (['published', 'scheduled', 'draft'] as $status)
                <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ __('news.states.'.$status) }}</option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ $filters['date']?->format('Y-m-d') }}" class="form-control" aria-label="{{ __('news.date') }}">
        <div class="flex gap-2">
            <x-admin.button variant="secondary" class="flex-1">{{ __('common.filter') }}</x-admin.button>
            <x-admin.button variant="ghost" :href="route('admin.news.index')">{{ __('common.reset') }}</x-admin.button>
        </div>
    </form>

    <x-admin.card flush>
        @forelse ($news as $item)
            <article class="flex gap-3 border-b border-neutral-100 p-3 last:border-0 sm:p-4">
                @if ($item->thumbnail)
                    <img src="{{ $item->thumbnail->url(150) }}" alt="" width="96" height="64" loading="lazy" class="h-16 w-20 shrink-0 rounded-lg object-cover sm:w-24">
                @else
                    <span class="flex h-16 w-20 shrink-0 items-center justify-center rounded-lg bg-neutral-100 text-neutral-400 sm:w-24"><x-admin.icon name="image" /></span>
                @endif

                <div class="min-w-0 flex-1">
                    <h2 class="leading-snug font-semibold">
                        <a href="{{ route('admin.news.edit', $item) }}" class="hover:text-brand">{{ $item->title }}</a>
                    </h2>
                    <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-neutral-500">
                        <x-admin.badge :color="['published' => 'green', 'scheduled' => 'blue', 'draft' => 'gray'][$item->state()]">{{ __('news.states.'.$item->state()) }}</x-admin.badge>
                        @if ($item->is_breaking) <x-admin.badge color="red">{{ __('news.breaking') }}</x-admin.badge> @endif
                        @if ($item->is_lead) <x-admin.badge color="amber">{{ __('news.lead') }}</x-admin.badge> @endif
                        <span>{{ $item->category->name }}</span>
                        @if ($byline = $item->reporter?->name ?? $item->byline_text)
                            <span>· {{ $byline }}</span>
                        @endif
                        @if ($item->user)
                            <span>· {{ __('news.by', ['name' => $item->user->name]) }}</span>
                        @endif
                        @if ($item->published_at)
                            <span>· {{ $item->published_at->format('j M Y, g:i A') }}</span>
                        @endif
                    </p>
                </div>
            </article>
        @empty
            <x-admin.empty-state icon="news" :title="__('news.empty')" />
        @endforelse
    </x-admin.card>

    <div class="mt-4">{{ $news->links() }}</div>
</x-admin.layout>
