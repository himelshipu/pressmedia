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

    <x-admin.table :items="$users" :empty-title="__('users.empty')" empty-icon="users">
        <x-slot:head>
            <th>{{ __('common.name') }}</th>
            <th class="max-lg:hidden">{{ __('users.email') }}</th>
            <th>{{ __('users.role') }}</th>
            <th class="max-md:hidden">{{ __('users.signed_in') }}</th>
            <th class="max-sm:hidden">{{ __('common.status') }}</th>
            <th class="text-right"><span class="sr-only">{{ __('common.actions') }}</span></th>
        </x-slot:head>
        @foreach ($users as $account)
            <tr>
                <td>
                    <a href="{{ route('admin.users.edit', $account) }}" class="flex items-center gap-3 font-semibold hover:text-brand">
                        <x-admin.avatar :name="$account->name" class="size-9!" />
                        {{ $account->name }}
                    </a>
                </td>
                <td class="text-neutral-600 max-lg:hidden">{{ $account->email }}</td>
                <td><x-admin.badge color="blue">{{ $account->role->label() }}</x-admin.badge></td>
                <td class="whitespace-nowrap text-neutral-600 max-md:hidden">{{ $account->last_login_at?->diffForHumans() ?? __('users.never_signed_in') }}</td>
                <td class="max-sm:hidden"><x-admin.badge :color="$account->is_active ? 'green' : 'gray'">{{ $account->is_active ? __('common.active') : __('common.inactive') }}</x-admin.badge></td>
                <td><x-admin.row-actions :edit="route('admin.users.edit', $account)" /></td>
            </tr>
        @endforeach
    </x-admin.table>
</x-admin.layout>
