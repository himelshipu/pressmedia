<x-admin.layout :title="__('users.title')" :subtitle="__('users.intro')">
    <x-slot:actions>
        @unless ($limit->isReached())
            <x-admin.button :href="route('admin.users.create')">{{ __('users.new') }}</x-admin.button>
        @endunless
    </x-slot:actions>

    @if ($limit->max() !== null)
        <x-admin.alert :type="$limit->isReached() ? 'warning' : 'success'" class="mb-4">
            {{ __('users.seats', ['used' => $limit->used(), 'max' => $limit->max()]) }}
            @if ($limit->isReached()) {{ __('users.limit_reached') }} @endif
        </x-admin.alert>
    @endif

    <x-admin.card flush>
        @forelse ($users as $account)
            <a href="{{ route('admin.users.edit', $account) }}" class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-b border-neutral-100 px-4 py-3 last:border-0 hover:bg-neutral-50">
                <span class="min-w-0 flex-1 max-sm:basis-full">
                    <span class="block truncate font-semibold">{{ $account->name }}</span>
                    <span class="block truncate text-sm text-neutral-500">{{ $account->email }}</span>
                </span>
                <span class="flex flex-wrap items-center gap-2 text-sm text-neutral-500">
                    <span>{{ $account->last_login_at ? __('users.last_login', ['time' => $account->last_login_at->diffForHumans()]) : __('users.never_signed_in') }}</span>
                    <x-admin.badge color="blue">{{ $account->role->label() }}</x-admin.badge>
                    @unless ($account->is_active)
                        <x-admin.badge>{{ __('common.inactive') }}</x-admin.badge>
                    @endunless
                </span>
            </a>
        @empty
            <x-admin.empty-state icon="users" :title="__('users.empty')" />
        @endforelse
    </x-admin.card>

    <div class="mt-4">{{ $users->links() }}</div>
</x-admin.layout>
