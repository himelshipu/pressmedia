@php
    $tabs = ['' => __('news.all'), 'published' => __('news.states.published'), 'scheduled' => __('news.states.scheduled'), 'draft' => __('news.states.draft')];
    $dots = ['published' => 'green', 'scheduled' => 'blue', 'draft' => 'gray'];
    $narrowed = $filters['category'] || $filters['date'];
@endphp
<x-admin.layout :title="__('news.title')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.news.create')" class="max-lg:hidden">
            <x-admin.icon name="pen" class="size-4!" /> {{ __('news.new') }}
        </x-admin.button>
    </x-slot:actions>

    <nav aria-label="{{ __('news.status') }}" class="-mx-4 flex gap-5 overflow-x-auto border-b border-neutral-200 px-4 lg:-mx-8 lg:px-8">
        @foreach ($tabs as $status => $label)
            <a href="{{ route('admin.news.index', array_filter(['status' => $status, 'category' => $filters['category'], 'search' => $filters['search']])) }}"
                @if ($filters['status'] === $status) aria-current="page" @endif
                @class(['-mb-px shrink-0 border-b-2 py-2 text-sm', 'border-neutral-900 font-semibold' => $filters['status'] === $status, 'border-transparent text-neutral-500 hover:text-neutral-900' => $filters['status'] !== $status])>
                {{ $label }}
                @if (isset($counts[$status]) && $counts[$status] > 0)
                    <span class="ml-1 text-xs text-neutral-400">{{ $counts[$status] }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <form method="GET" role="search" x-data="{ more: @js((bool) $narrowed) }" class="flex flex-wrap items-center gap-2 py-3">
        <input type="hidden" name="status" value="{{ $filters['status'] }}">
        <input type="search" name="search" value="{{ $filters['search'] }}" class="form-control w-auto! min-w-0 flex-1 lg:max-w-sm" placeholder="{{ __('news.search') }}" aria-label="{{ __('news.search') }}">
        <x-admin.button type="button" variant="secondary" class="lg:hidden" x-on:click="more = ! more" x-bind:aria-expanded="more">
            <x-admin.icon name="sliders" class="size-4!" /><span class="sr-only">{{ __('common.filter') }}</span>
        </x-admin.button>
        <div class="contents" x-bind:class="more || 'max-lg:hidden!'">
            <select name="category" class="form-control max-lg:order-last lg:w-48!" aria-label="{{ __('news.category') }}" x-on:change="$el.form.requestSubmit()">
                <option value="">{{ __('news.all_categories') }}</option>
                @foreach ($categories as $id => $name)
                    <option value="{{ $id }}" @selected($filters['category'] === $id)>{{ $name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $filters['date']?->format('Y-m-d') }}" class="form-control max-lg:order-last lg:w-40!" aria-label="{{ __('news.date') }}" x-on:change="$el.form.requestSubmit()">
        </div>
        <x-admin.button variant="secondary" class="max-lg:hidden">{{ __('common.filter') }}</x-admin.button>
        @if ($filters['search'] !== '' || $narrowed)
            <x-admin.button variant="ghost" :href="route('admin.news.index')">{{ __('common.reset') }}</x-admin.button>
        @endif
    </form>

    <div class="border-t border-neutral-200">
        @forelse ($news as $item)
            <article class="relative grid grid-cols-[minmax(0,1fr)_4.5rem] items-center gap-x-3 border-b border-neutral-100 py-2.5 hover:bg-neutral-50
                lg:grid-cols-[3.5rem_minmax(0,1fr)_10rem_11rem_7rem_9rem] lg:gap-x-4 lg:py-2">
                <div class="max-lg:order-2 max-lg:row-span-2">
                    @if ($item->thumbnail)
                        <img src="{{ $item->thumbnail->url(150) }}" alt="" width="72" height="48" loading="lazy" class="aspect-[3/2] w-full rounded object-cover">
                    @else
                        <span class="flex aspect-[3/2] w-full items-center justify-center rounded bg-neutral-100 text-neutral-300"><x-admin.icon name="image" class="size-4!" /></span>
                    @endif
                </div>

                <div class="min-w-0">
                    <h2 class="text-[15px] leading-snug font-semibold">
                        {{-- The whole row opens the story. --}}
                        <a href="{{ route('admin.news.edit', $item) }}" class="after:absolute after:inset-0">{{ $item->title }}</a>
                    </h2>
                    @if ($item->is_breaking || $item->is_lead)
                        <p class="text-[11px] font-semibold tracking-wide uppercase">
                            @if ($item->is_breaking) <span class="mr-2 text-red-700">{{ __('news.breaking') }}</span> @endif
                            @if ($item->is_lead) <span class="text-amber-700">{{ __('news.lead') }}</span> @endif
                        </p>
                    @endif
                </div>

                <div class="contents max-lg:col-start-1 max-lg:flex max-lg:flex-wrap max-lg:items-center max-lg:gap-x-2.5 max-lg:text-xs max-lg:text-neutral-500">
                    <p class="truncate lg:text-sm lg:text-neutral-600">{{ $item->category->name }}</p>
                    <p class="truncate lg:text-sm lg:text-neutral-600">
                        {{ $item->reporter?->name ?? $item->byline_text }}
                        @if ($item->user)
                            <span class="block truncate text-xs text-neutral-400 max-lg:hidden">{{ __('news.by', ['name' => $item->user->name]) }}</span>
                        @endif
                    </p>
                    <p><x-admin.badge :color="$dots[$item->state()]">{{ __('news.states.'.$item->state()) }}</x-admin.badge></p>
                    <p class="tabular-nums lg:text-right lg:text-xs lg:text-neutral-500">
                        <time title="{{ ($item->published_at ?? $item->updated_at)->format('j M Y, g:i A') }}">{{ ($item->published_at ?? $item->updated_at)->format('j M, g:i A') }}</time>
                    </p>
                </div>
            </article>
        @empty
            <x-admin.empty-state icon="news" :title="__('news.empty')" />
        @endforelse
    </div>

    <div class="mt-4">{{ $news->links() }}</div>
</x-admin.layout>
