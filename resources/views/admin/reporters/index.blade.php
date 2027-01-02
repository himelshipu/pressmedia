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
        <x-admin.card flush class="overflow-hidden">
            <ul class="grid lg:grid-cols-2 2xl:grid-cols-3">
                @foreach ($reporters as $reporter)
                    <li class="border-b border-rule">
                        <a href="{{ route('admin.reporters.edit', $reporter) }}" class="flex items-center gap-3 px-[18px] py-3 hover:bg-neutral-50">
                            <x-admin.avatar :src="$reporter->photoUrl()" :name="$reporter->name" class="size-11!" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-bn text-[15px] font-semibold">{{ $reporter->name }}</span>
                                <span class="block truncate font-bn text-xs text-neutral-500">{{ $reporter->designation }}</span>
                            </span>
                            @unless ($reporter->is_active)
                                <x-admin.badge>{{ __('common.inactive') }}</x-admin.badge>
                            @endunless
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-admin.card>
        <div class="mt-4">{{ $reporters->links() }}</div>
    @endif
</x-admin.layout>
