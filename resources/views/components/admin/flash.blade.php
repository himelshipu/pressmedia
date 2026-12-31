@foreach (['status' => 'success', 'warning' => 'warning', 'error' => 'error'] as $key => $type)
    @if (session($key))
        <div x-data="{ shown: true }" x-show="shown" class="relative mb-4">
            <x-admin.alert :type="$type" class="pr-12">{{ session($key) }}</x-admin.alert>
            <button type="button" x-on:click="shown = false" class="absolute top-1.5 right-2 rounded p-1.5 opacity-60 hover:opacity-100">
                <x-admin.icon name="close" class="size-4!" />
                <span class="sr-only">{{ __('admin.layout.dismiss') }}</span>
            </button>
        </div>
    @endif
@endforeach
