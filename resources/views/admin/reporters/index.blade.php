<x-admin.layout :title="__('reporters.title')" :subtitle="__('reporters.intro')">
    <x-slot:actions>
        <x-admin.button :href="route('admin.reporters.create')">{{ __('reporters.new') }}</x-admin.button>
    </x-slot:actions>

    <form method="GET" role="search" class="mb-4 max-w-sm">
        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="{{ __('reporters.search') }}" aria-label="{{ __('reporters.search') }}">
    </form>

    @if ($reporters->isEmpty())
        <x-admin.card flush><x-admin.empty-state icon="id" :title="__('reporters.empty')" /></x-admin.card>
    @else
        <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($reporters as $reporter)
                <li>
                    <a href="{{ route('admin.reporters.edit', $reporter) }}" class="flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-4 shadow-xs hover:border-neutral-400">
                        <x-admin.avatar :src="$reporter->photoUrl()" :name="$reporter->name" class="size-12!" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-semibold">{{ $reporter->name }}</span>
                            <span class="block truncate text-sm text-neutral-500">{{ $reporter->designation }}</span>
                        </span>
                        @unless ($reporter->is_active)
                            <x-admin.badge>{{ __('common.inactive') }}</x-admin.badge>
                        @endunless
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="mt-4">{{ $reporters->links() }}</div>
    @endif
</x-admin.layout>
