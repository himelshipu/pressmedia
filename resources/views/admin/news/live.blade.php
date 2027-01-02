<x-admin.layout :title="__('live.title')">
    <x-slot:actions>
        <x-admin.button variant="secondary" :href="route('admin.news.edit', $news)">{{ __('live.back') }}</x-admin.button>
    </x-slot:actions>

    <div class="max-w-2xl">
        <p class="font-serif text-xl font-bold">{{ $news->title }}</p>

        <form method="POST" action="{{ route('admin.news.live.store', $news) }}" class="mt-4 space-y-3"
            x-data x-on:keydown.ctrl.enter="$el.requestSubmit()" x-on:keydown.meta.enter="$el.requestSubmit()">
            @csrf
            <x-admin.input name="title" :label="__('live.heading')" maxlength="255" data-bijoy />
            <x-admin.textarea name="content" :label="__('live.text')" rows="4" maxlength="5000" required data-bijoy />
            <x-admin.button>{{ __('live.add') }}</x-admin.button>
        </form>

        <ul class="mt-8 border-t border-neutral-200">
            @forelse ($updates as $update)
                <li class="flex items-start gap-3 border-b border-neutral-100 py-3">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-neutral-500">{{ $update->created_at->format('j M, g:i A') }}</p>
                        @if ($update->title) <p class="font-semibold">{{ $update->title }}</p> @endif
                        <p class="text-sm whitespace-pre-line">{{ $update->content }}</p>
                    </div>
                    <x-admin.delete-button :action="route('admin.news.live.destroy', [$news, $update->id])" :name="\Illuminate\Support\Str::limit($update->title ?? $update->content, 60)" :id="'delete-update-'.$update->id" />
                </li>
            @empty
                <li class="py-6 text-sm text-neutral-500">{{ __('live.empty') }}</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $updates->links() }}</div>
    </div>
</x-admin.layout>
