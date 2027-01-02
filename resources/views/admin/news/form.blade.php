{{--
    The writing screen. The page is laid out like the story itself; everything
    that is not part of the story waits in "Details".
--}}
@php
    $state = $news->exists ? $news->state() : 'draft';
    $isDraft = $state === 'draft';
    $tags = old('tags', $news->exists ? $news->tags->pluck('name')->all() : []);
    $suggest = route('admin.tags.suggest');
    $details = $errors->hasAny(['published_at', 'event_id', 'pin_section', 'pin_position', 'pin_expires_at', 'slug', 'excerpt', 'meta_title', 'meta_description']);
    $headings = [
        'shoulder' => ['text-sm font-semibold text-brand', __('news.shoulder'), false],
        'title' => ['font-serif text-[1.75rem] leading-[1.4] font-bold sm:text-4xl sm:leading-[1.4]', __('news.headline'), true],
        'sub_title' => ['text-lg text-neutral-600', __('news.sub_title'), false],
    ];
@endphp
<x-admin.layout :title="$news->exists ? __('news.edit') : __('news.new')" focus>
    <form method="POST" action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}"
        x-data="newsForm" x-init="details = @js($details)" x-on:input="dirty = true; score()" x-on:change="dirty = true" x-on:submit="submitting($event)"
        x-on:keydown.window="shortcut($event)" x-on:keydown.enter="ignoreEnter($event)" x-on:keydown.escape.window="details = false"
        x-on:beforeunload.window="warn($event)">
        @csrf
        @if ($news->exists) @method('PUT') @endif

        <header class="sticky top-0 z-20 flex h-14 items-center gap-2 border-b border-neutral-200 bg-white px-2 sm:px-4">
            <a href="{{ route('admin.news.index') }}" class="flex items-center gap-2 rounded-md p-2 text-sm font-semibold text-neutral-600 hover:bg-neutral-100">
                <x-admin.icon name="back" />
                <span class="max-sm:sr-only">{{ __('news.title') }}</span>
            </a>
            <h1 class="sr-only">{{ $news->exists ? __('news.edit') : __('news.new') }}</h1>
            <x-admin.badge :color="['published' => 'green', 'scheduled' => 'blue', 'draft' => 'gray'][$state]" class="ml-1">{{ __('news.states.'.$state) }}</x-admin.badge>
            <span x-cloak x-show="dirty" class="truncate text-xs text-neutral-400">{{ __('news.unsaved') }}</span>

            @if ($news->exists && ! $isDraft && feature('photocard'))
                <x-admin.button variant="ghost" class="max-sm:hidden" :href="route('admin.photocards.create', $news->id)">{{ __('photocards.title') }}</x-admin.button>
            @endif
            @if ($news->exists && $news->is_live && feature('live'))
                <x-admin.button variant="ghost" class="ml-auto" :href="route('admin.news.live', $news)">{{ __('live.manage') }}</x-admin.button>
            @endif

            <x-admin.button type="button" variant="ghost" @class(['ml-auto' => ! ($news->exists && $news->is_live && feature('live'))]) x-on:click="details = true" x-bind:aria-expanded="details" aria-controls="details">
                <x-admin.icon name="sliders" class="size-4!" /> {{ __('news.details') }}
                <span aria-hidden="true" class="size-2 rounded-full" x-bind:class="{ good: 'bg-green-500', fair: 'bg-amber-500', poor: 'bg-red-500' }[seo.level]"></span>
                <span class="sr-only" x-text="@js(__('news.seo_score')) + ' ' + seo.passed + '/5'"></span>
            </x-admin.button>

            {{-- On phones these sit at the bottom, under the thumb. --}}
            <div class="flex gap-2 max-lg:fixed max-lg:inset-x-0 max-lg:bottom-0 max-lg:z-20 max-lg:border-t max-lg:border-neutral-200 max-lg:bg-white max-lg:p-3 max-lg:pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                {{-- "Save" comes first so that it is the form's default button. --}}
                @if ($isDraft)
                    <x-admin.button variant="secondary" class="max-lg:flex-1" name="action" value="save" data-shortcut="save">{{ __('news.save_draft') }}</x-admin.button>
                    <x-admin.button class="max-lg:flex-1" name="action" value="publish" data-shortcut="publish">{{ __('news.publish') }}</x-admin.button>
                @else
                    <x-admin.button variant="ghost" name="action" value="unpublish">{{ __('news.unpublish') }}</x-admin.button>
                    <x-admin.button class="max-lg:flex-1" name="action" value="save" data-shortcut="save publish">{{ __('news.update') }}</x-admin.button>
                @endif
            </div>
        </header>

        <div class="mx-auto w-full max-w-[48rem] px-4 pt-5 pb-32 lg:pt-8">
            <x-admin.flash />
            @if ($errors->any())
                <x-admin.alert type="error" class="mb-4">{{ $errors->first() }}</x-admin.alert>
            @endif

            <div x-data="{ reporter: @js((string) old('reporter_id', $news->reporter_id)) }" class="flex flex-wrap items-center gap-2">
                <select name="category_id" required aria-label="{{ __('news.category') }}" @class(['pill-field', 'border-red-500!' => $errors->has('category_id')])>
                    <option value="">{{ __('news.choose_category') }}</option>
                    @foreach ($categories as $id => $name)
                        <option value="{{ $id }}" @selected((string) old('category_id', $news->category_id) === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
                <select name="reporter_id" x-model="reporter" aria-label="{{ __('news.reporter') }}" class="pill-field">
                    <option value="">{{ __('news.no_reporter') }}</option>
                    @foreach ($reporters as $id => $name)
                        <option value="{{ $id }}" @selected((string) old('reporter_id', $news->reporter_id) === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
                <input x-show="! reporter" type="text" name="byline_text" value="{{ old('byline_text', $news->byline_text) }}" maxlength="100" data-bijoy
                    placeholder="{{ __('news.byline') }}" aria-label="{{ __('news.byline') }}" class="pill-field w-44">
            </div>

            <div class="mt-4 space-y-1">
                @foreach ($headings as $field => [$look, $label, $required])
                    <div>
                        <textarea name="{{ $field }}" rows="1" maxlength="255" data-bijoy data-single @required($required)
                            placeholder="{{ $label }}" aria-label="{{ $label }}" x-init="grow($el)" x-on:input="grow($el)"
                            class="story-line {{ $look }}">{{ old($field, $news->{$field}) }}</textarea>
                        @error($field) <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>

            <figure class="mt-4 mb-5">
                <x-admin.media-picker name="thumbnail_id" :label="__('news.thumbnail')" :media="$thumbnail" hero />
                <input type="text" name="thumbnail_caption" value="{{ old('thumbnail_caption', $news->thumbnail_caption) }}" maxlength="255" data-bijoy
                    placeholder="{{ __('news.caption') }}" aria-label="{{ __('news.caption') }}" class="story-line mt-1 text-sm text-neutral-500">
            </figure>

            <x-admin.editor name="body" :label="__('news.body')" :value="$news->body?->body" />

            <div x-data="tagInput(@js(array_values($tags)), @js($suggest))" x-on:collect-tags.window="add()" class="mt-8 flex flex-wrap items-center gap-2 border-t border-neutral-200 pt-4">
                <label for="tag-entry" class="text-sm font-semibold text-neutral-500">{{ __('news.tags') }}</label>
                <ul class="contents">
                    <template x-for="(tag, index) in tags" x-bind:key="tag">
                        <li class="flex items-center gap-1 rounded bg-neutral-100 py-1 pr-1 pl-2.5 text-sm">
                            <span x-text="tag"></span>
                            <input type="hidden" name="tags[]" x-bind:value="tag">
                            <button type="button" x-on:click="remove(index)" class="rounded p-0.5 hover:bg-neutral-300" x-bind:aria-label="@js(__('news.remove_tag')) + ' ' + tag">
                                <x-admin.icon name="close" class="size-3.5!" />
                            </button>
                        </li>
                    </template>
                </ul>
                <input id="tag-entry" type="text" x-model="entry" list="tag-options" maxlength="100" autocomplete="off" data-bijoy
                    x-on:input.debounce.250ms="suggest()" x-on:keydown.enter.prevent="add()" x-on:keydown="comma($event)"
                    x-on:blur="add()" class="story-line w-auto! min-w-40 flex-1 text-sm" placeholder="{{ __('news.tags_hint') }}">
                <datalist id="tag-options">
                    <template x-for="option in options" x-bind:key="option"><option x-bind:value="option"></option></template>
                </datalist>
            </div>
        </div>

        {{-- Kept in the form, only out of sight. --}}
        <div x-cloak x-show="details" x-transition.opacity x-on:click="details = false" class="fixed inset-0 z-30 bg-neutral-950/30"></div>
        <aside id="details" x-cloak x-show="details" x-transition:enter="transition duration-200" x-transition:enter-start="translate-x-full"
            x-transition:leave="transition duration-150" x-transition:leave-end="translate-x-full" aria-label="{{ __('news.details') }}"
            class="fixed inset-y-0 right-0 z-40 flex w-full flex-col border-l border-neutral-200 bg-white sm:w-[26rem]">
            <div class="flex h-14 shrink-0 items-center justify-between border-b border-neutral-200 px-5">
                <h2 class="font-semibold">{{ __('news.details') }}</h2>
                <x-admin.button type="button" x-on:click="details = false">{{ __('news.done') }}</x-admin.button>
            </div>

            <div class="flex-1 divide-y divide-neutral-200 overflow-y-auto px-5 [&>*]:py-5">
                <div class="space-y-4">
                    <x-admin.input type="datetime-local" name="published_at" :label="__('news.publish_at')" :value="$news->published_at?->format('Y-m-d\TH:i')" :hint="__('news.publish_at_hint')" />
                    <div class="space-y-3">
                        <x-admin.checkbox name="is_breaking" :label="__('news.breaking')" :checked="$news->is_breaking" />
                        @if (feature('webpush') && auth()->user()->can('push.send'))
                            <x-admin.checkbox name="send_push" :label="__('news.send_push')" :checked="! $news->exists || $news->send_push" />
                        @endif
                        <x-admin.checkbox name="is_lead" :label="__('news.lead')" :checked="$news->is_lead" />
                        @feature('live')
                            <x-admin.checkbox name="is_live" :label="__('news.live')" :checked="$news->is_live" />
                        @endfeature
                    </div>
                    @if ($events !== null)
                        <x-admin.select name="event_id" :label="__('news.event')" :options="$events" :value="$news->event_id" :placeholder="__('news.no_event')" />
                    @endif
                </div>

                @can('homepage.pin')
                    <fieldset class="space-y-3" x-data="{ section: @js((string) old('pin_section', $pin?->home_section_id)) }">
                        <legend class="sr-only">{{ __('news.pin') }}</legend>
                        <x-admin.select name="pin_section" :label="__('news.pin')" :options="$pinSections" :value="$pin?->home_section_id" :placeholder="__('news.not_pinned')" x-model="section" />
                        <div x-cloak x-show="section" class="space-y-3">
                            <x-admin.input type="number" name="pin_position" :label="__('news.pin_position')" :value="$pin?->position ?? 1" min="1" max="{{ \App\Models\HomeSection::MAX_ITEMS }}" />
                            <x-admin.input type="datetime-local" name="pin_expires_at" :label="__('news.pin_until')" :value="$pin?->expires_at?->format('Y-m-d\TH:i')" :hint="__('news.pin_until_hint')" />
                        </div>
                    </fieldset>
                @endcan

                <div class="space-y-4">
                    <h3 class="text-sm font-semibold">{{ __('news.seo') }}</h3>
                    <ul class="space-y-1 text-sm" aria-label="{{ __('news.seo_score') }}">
                        @foreach (__('news.seo_checks') as $check => $label)
                            <li class="flex items-start gap-2" x-bind:class="seo.checks.{{ $check }} ? 'text-neutral-400' : 'text-neutral-900'">
                                <span aria-hidden="true" class="w-4 shrink-0 font-bold" x-bind:class="seo.checks.{{ $check }} ? 'text-green-600' : 'text-red-600'" x-text="seo.checks.{{ $check }} ? '✓' : '✕'"></span>
                                <span>{{ $label }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <x-admin.input name="slug" :label="__('news.slug')" :value="$news->slug" :hint="__('news.slug_hint')" maxlength="150" />
                    <x-admin.textarea name="excerpt" :label="__('news.excerpt')" :value="$news->excerpt" :hint="__('news.excerpt_hint')" rows="3" maxlength="500" data-bijoy />
                    <x-admin.input name="meta_title" :label="__('news.meta_title')" :value="$news->meta_title" maxlength="255" data-bijoy />
                    <x-admin.textarea name="meta_description" :label="__('news.meta_description')" :value="$news->meta_description" rows="3" maxlength="500" data-bijoy />
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-neutral-500 max-lg:hidden">{{ __('news.shortcuts') }}</p>
                    @if ($news->exists)
                        @can('delete', $news)
                            <x-admin.button type="button" variant="ghost" class="text-red-700! hover:bg-red-50!" x-data x-on:click="$dispatch('open-modal', 'delete')">{{ __('news.delete') }}</x-admin.button>
                        @endcan
                    @endif
                </div>
            </div>
        </aside>
    </form>

    <x-admin.media-library />

    @if ($news->exists)
        @can('delete', $news)
            <x-admin.modal name="delete" :title="__('common.confirm_title')">
                {{ __('common.confirm_delete', ['name' => $news->title]) }}
                <x-slot:footer>
                    <form method="dialog"><x-admin.button variant="secondary">{{ __('common.cancel') }}</x-admin.button></form>
                    <form method="POST" action="{{ route('admin.news.destroy', $news) }}">
                        @csrf @method('DELETE')
                        <x-admin.button variant="danger">{{ __('common.delete') }}</x-admin.button>
                    </form>
                </x-slot:footer>
            </x-admin.modal>
        @endcan
    @endif
</x-admin.layout>
