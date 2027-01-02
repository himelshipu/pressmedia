{{-- docs/design/admin/html/mobile-quick-post.html --}}
@php
    $user = auth()->user();
    $posted = session('posted');
    $pushes = feature('webpush') && $user->can('push.send');
    $config = [
        'upload' => route('admin.media.store'),
        'posted' => (bool) $posted,
        'errors' => $errors->any(),
        'failed' => __('common.save_failed'),
        'initial' => [
            'title' => (string) old('title'),
            'story' => (string) old('story'),
            'category' => (string) old('category_id'),
            'breaking' => (bool) old('is_breaking'),
        ],
    ];
    $box = 'block rounded-xl border border-neutral-200 bg-white px-3.5 py-3 focus-within:border-brand';
@endphp
<x-admin.layout :title="__('news.quick.title')" bare>
    <form method="POST" action="{{ route('admin.quick-post.store') }}" x-data="quickPost(@js($config))" x-on:input="keep()" x-on:change="keep()"
        class="mx-auto w-full max-w-[30rem] pb-28">
        @csrf

        <div class="flex items-center justify-between gap-3 px-[18px] pt-4 pb-2">
            <h1 class="text-xl font-bold">{{ __('news.quick.title') }}</h1>
            <span x-cloak x-show="saved" class="text-xs text-neutral-500" title="{{ __('news.quick.saved_hint') }}">{{ __('news.quick.saved') }}</span>
        </div>

        <div class="flex flex-col gap-3 px-[18px]">
            @if ($posted)
                <x-admin.alert type="success">
                    {{ __('news.saved_as.'.$posted['state']) }}
                    <a href="{{ route('admin.news.edit', $posted['id']) }}" class="font-semibold underline">{{ __('news.quick.open') }}</a>
                </x-admin.alert>
            @endif
            @if ($errors->any())
                <x-admin.alert type="error">{{ $errors->first() }}</x-admin.alert>
            @endif

            <input type="hidden" name="thumbnail_id" x-bind:value="picture?.id ?? ''">
            <input type="file" accept="image/*" capture="environment" x-ref="camera" x-on:change.stop="choose($event)" class="sr-only" tabindex="-1" aria-hidden="true">
            <input type="file" accept="image/*" x-ref="gallery" x-on:change.stop="choose($event)" class="sr-only" tabindex="-1" aria-hidden="true">

            <div class="relative h-[168px] overflow-hidden rounded-[14px] border border-dashed border-neutral-300 bg-white" x-bind:class="picture && 'border-0'">
                <template x-if="picture"><img x-bind:src="picture.url" x-bind:alt="picture.alt" width="354" height="168" class="size-full object-cover"></template>
                <button type="button" x-show="! picture" x-on:click="$refs.camera.click()" class="flex size-full flex-col items-center justify-center gap-2 font-semibold text-neutral-500">
                    <x-admin.icon name="camera" class="size-6!" />
                    <span x-text="uploading ? @js(__('news.quick.uploading')) : @js(__('news.quick.picture'))">{{ __('news.quick.picture') }}</span>
                </button>
                <button type="button" x-cloak x-show="picture" x-on:click="$refs.camera.click()" class="absolute right-2.5 bottom-2.5 h-[34px] rounded-[9px] bg-white/90 px-3 font-semibold">
                    <span x-text="uploading ? @js(__('news.quick.uploading')) : @js(__('news.quick.retake'))"></span>
                </button>
            </div>
            <p x-cloak x-show="error" x-text="error" role="alert" class="text-[13px] text-red-700"></p>
            <div class="flex gap-2">
                <button type="button" x-on:click="$refs.camera.click()" class="h-11 flex-1 rounded-[10px] border border-neutral-200 bg-white font-semibold">{{ __('news.quick.camera') }}</button>
                <button type="button" x-on:click="$refs.gallery.click()" class="h-11 flex-1 rounded-[10px] border border-neutral-200 bg-white font-semibold">{{ __('news.quick.gallery') }}</button>
            </div>

            <label class="{{ $box }}">
                <span class="text-xs font-semibold text-neutral-500">{{ __('news.quick.headline') }}</span>
                <textarea name="title" rows="1" maxlength="255" required data-bijoy x-model="story.title"
                    class="mt-1 block field-sizing-content w-full resize-none bg-transparent font-bn text-[17px] leading-[1.45] font-bold outline-none">{{ old('title') }}</textarea>
            </label>
            <label class="{{ $box }}">
                <span class="text-xs font-semibold text-neutral-500">{{ __('news.quick.story') }}</span>
                <textarea name="story" rows="3" maxlength="20000" data-bijoy x-model="story.story"
                    class="mt-1 block field-sizing-content min-h-12 w-full resize-none bg-transparent font-bn text-[15px] leading-[1.6] text-neutral-700 outline-none">{{ old('story') }}</textarea>
            </label>

            <fieldset>
                <legend class="sr-only">{{ __('news.category') }}</legend>
                <div class="flex flex-wrap gap-2 font-bn">
                    @foreach ($categories as $id => $name)
                        <label class="cursor-pointer rounded-full border border-neutral-200 bg-white px-3 py-1.5 has-checked:border-brand has-checked:bg-brand has-checked:font-semibold has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-brand"
                            @if ($loop->index >= 3) x-cloak x-show="all || story.category === '{{ $id }}'" @endif>
                            <input type="radio" name="category_id" value="{{ $id }}" required x-model="story.category" class="sr-only">{{ $name }}
                        </label>
                    @endforeach
                    @if (count($categories) > 3)
                        <button type="button" x-on:click="all = ! all" x-bind:aria-expanded="all" class="px-2 py-1.5 font-sans font-semibold text-brand">{{ __('news.quick.more') }}</button>
                    @endif
                </div>
            </fieldset>

            <label class="flex items-center justify-between gap-4 rounded-xl border border-neutral-200 bg-white px-3.5 py-3">
                <span>
                    <b class="block">{{ __('news.breaking') }}</b>
                    <span class="block text-xs text-neutral-500">{{ __($pushes ? 'news.quick.push_hint' : 'news.quick.ticker_hint') }}</span>
                </span>
                <input type="checkbox" name="is_breaking" value="1" role="switch" class="switch switch-lg switch-alert" x-model="story.breaking">
            </label>
        </div>

        {{-- Above the tab bar of a phone. --}}
        <div class="fixed inset-x-0 bottom-[calc(44px+max(18px,env(safe-area-inset-bottom)))] z-10 border-t border-neutral-200 bg-white px-[18px] py-3 md:bottom-0 md:left-[var(--rail)]">
            <div class="mx-auto flex max-w-[27.75rem] gap-2.5">
                <button type="submit" name="action" value="save" class="h-12 rounded-xl border border-neutral-200 bg-white px-4 font-semibold">{{ __('news.quick.save') }}</button>
                @can('publish', \App\Models\News::class)
                    <button type="submit" name="action" value="publish" x-bind:disabled="uploading" class="h-12 flex-1 rounded-xl bg-brand text-[15px] font-bold text-white disabled:opacity-60">{{ __('news.quick.publish') }}</button>
                @endcan
            </div>
        </div>
    </form>
</x-admin.layout>
