@php
    $state = $news->exists ? $news->state() : 'draft';
    $isDraft = $state === 'draft';
    $tags = old('tags', $news->exists ? $news->tags->pluck('name')->all() : []);
    $config = [
        'upload' => route('admin.media.store'),
        'suggest' => route('admin.tags.suggest'),
        'linkPrompt' => __('news.link_prompt'),
        'failed' => __('common.save_failed'),
    ];
@endphp
<x-admin.layout :title="$news->exists ? __('news.edit') : __('news.new')">
    @if ($errors->any())
        <x-admin.alert type="error" class="mb-4">{{ $errors->first() }}</x-admin.alert>
    @endif

    <form method="POST" action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}"
        x-data="newsForm" x-on:input="dirty = true" x-on:change="dirty = true" x-on:submit="submitting($event)"
        x-on:keydown.window="shortcut($event)" x-on:keydown.enter="ignoreEnter($event)" x-on:beforeunload.window="warn($event)"
        class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_20rem]">
        @csrf
        @if ($news->exists) @method('PUT') @endif

        <div class="min-w-0 space-y-4">
            <x-admin.input name="shoulder" :label="__('news.shoulder')" :value="$news->shoulder" maxlength="255" data-bijoy />
            <x-admin.input name="title" :label="__('news.headline')" :value="$news->title" maxlength="255" required data-bijoy class="text-lg! font-semibold" />
            <x-admin.input name="sub_title" :label="__('news.sub_title')" :value="$news->sub_title" maxlength="255" data-bijoy />

            <x-admin.editor name="body" :label="__('news.body')" :value="$news->body?->body" />

            <details class="rounded-xl border border-neutral-200 bg-white" @if ($errors->hasAny(['slug', 'excerpt', 'meta_title', 'meta_description'])) open @endif>
                <summary class="cursor-pointer px-5 py-3.5 font-semibold">{{ __('news.seo') }}</summary>
                <div class="space-y-4 border-t border-neutral-100 p-5">
                    <x-admin.input name="slug" :label="__('news.slug')" :value="$news->slug" :hint="__('news.slug_hint')" maxlength="150" />
                    <x-admin.textarea name="excerpt" :label="__('news.excerpt')" :value="$news->excerpt" :hint="__('news.excerpt_hint')" rows="2" maxlength="500" data-bijoy />
                    <x-admin.input name="meta_title" :label="__('news.meta_title')" :value="$news->meta_title" maxlength="255" data-bijoy />
                    <x-admin.textarea name="meta_description" :label="__('news.meta_description')" :value="$news->meta_description" rows="2" maxlength="500" data-bijoy />
                </div>
            </details>
        </div>

        <div class="space-y-4">
            <x-admin.card :title="__('news.publishing')">
                <div class="space-y-4">
                    <p class="flex items-center justify-between text-sm">
                        <span class="text-neutral-600">{{ __('news.status') }}</span>
                        <x-admin.badge :color="['published' => 'green', 'scheduled' => 'blue', 'draft' => 'gray'][$state]">{{ __('news.states.'.$state) }}</x-admin.badge>
                    </p>
                    <x-admin.input type="datetime-local" name="published_at" :label="__('news.publish_at')" :value="$news->published_at?->format('Y-m-d\TH:i')" :hint="__('news.publish_at_hint')" />

                    <div class="flex flex-wrap gap-2 max-lg:fixed max-lg:inset-x-0 max-lg:mb-0! max-lg:bottom-0 max-lg:z-20 max-lg:border-t max-lg:border-neutral-200 max-lg:bg-white max-lg:p-3">
                        {{-- "Save" comes first so that it is the form's default button. --}}
                        @if ($isDraft)
                            <x-admin.button variant="secondary" class="flex-1" name="action" value="save" data-shortcut="save">{{ __('news.save_draft') }}</x-admin.button>
                            <x-admin.button class="flex-1" name="action" value="publish" data-shortcut="publish">{{ __('news.publish') }}</x-admin.button>
                        @else
                            <x-admin.button class="flex-1" name="action" value="save" data-shortcut="save publish">{{ __('news.update') }}</x-admin.button>
                            <x-admin.button variant="secondary" name="action" value="unpublish">{{ __('news.unpublish') }}</x-admin.button>
                        @endif
                    </div>
                    <p class="text-xs text-neutral-500 max-lg:hidden">{{ __('news.shortcuts') }}</p>
                </div>
            </x-admin.card>

            <x-admin.card>
                <div class="space-y-4">
                    <x-admin.select name="category_id" :label="__('news.category')" :options="$categories" :value="$news->category_id" :placeholder="__('news.choose_category')" required />

                    <div x-data="{ reporter: @js((string) old('reporter_id', $news->reporter_id)) }" class="space-y-4">
                        <x-admin.select name="reporter_id" :label="__('news.reporter')" :options="$reporters" :value="$news->reporter_id" :placeholder="__('news.no_reporter')" x-model="reporter" />
                        <div x-show="! reporter">
                            <x-admin.input name="byline_text" :label="__('news.byline')" :value="$news->byline_text" :hint="__('news.byline_hint')" maxlength="100" data-bijoy />
                        </div>
                    </div>

                    @if ($events !== null)
                        <x-admin.select name="event_id" :label="__('news.event')" :options="$events" :value="$news->event_id" :placeholder="__('news.no_event')" />
                    @endif

                    <x-admin.media-picker name="thumbnail_id" :label="__('news.thumbnail')" :media="$thumbnail" />
                    <x-admin.input name="thumbnail_caption" :label="__('news.caption')" :value="$news->thumbnail_caption" maxlength="255" data-bijoy />

                    <div x-data="tagInput(@js(array_values($tags)), @js($config['suggest']))" x-on:collect-tags.window="add()">
                        <label for="tag-entry" class="block text-sm font-medium text-neutral-700">{{ __('news.tags') }}</label>
                        <ul class="mt-1.5 flex flex-wrap gap-1.5" x-show="tags.length">
                            <template x-for="(tag, index) in tags" x-bind:key="tag">
                                <li class="flex items-center gap-1 rounded-full bg-neutral-100 py-1 pr-1 pl-3 text-sm">
                                    <span x-text="tag"></span>
                                    <input type="hidden" name="tags[]" x-bind:value="tag">
                                    <button type="button" x-on:click="remove(index)" class="rounded-full p-0.5 hover:bg-neutral-200" x-bind:aria-label="@js(__('news.remove_tag')) + ' ' + tag">
                                        <x-admin.icon name="close" class="size-3.5!" />
                                    </button>
                                </li>
                            </template>
                        </ul>
                        <input id="tag-entry" type="text" x-model="entry" list="tag-options" maxlength="100" autocomplete="off" data-bijoy
                            x-on:input.debounce.250ms="suggest()" x-on:keydown.enter.prevent="add()" x-on:keydown="comma($event)"
                            x-on:blur="add()" class="form-control mt-1.5" placeholder="{{ __('news.tags_hint') }}">
                        <datalist id="tag-options">
                            <template x-for="option in options" x-bind:key="option"><option x-bind:value="option"></option></template>
                        </datalist>
                    </div>

                    <div class="space-y-2.5 border-t border-neutral-100 pt-4">
                        <x-admin.checkbox name="is_breaking" :label="__('news.breaking')" :checked="$news->is_breaking" />
                        <x-admin.checkbox name="is_lead" :label="__('news.lead')" :checked="$news->is_lead" />
                        @feature('live')
                            <x-admin.checkbox name="is_live" :label="__('news.live')" :checked="$news->is_live" />
                        @endfeature
                    </div>

                    @can('homepage.pin')
                        <fieldset class="space-y-3 border-t border-neutral-100 pt-4" x-data="{ section: @js((string) old('pin_section', $pin?->home_section_id)) }">
                            <legend class="sr-only">{{ __('news.pin') }}</legend>
                            <x-admin.select name="pin_section" :label="__('news.pin')" :options="$pinSections" :value="$pin?->home_section_id" :placeholder="__('news.not_pinned')" x-model="section" />
                            <div x-cloak x-show="section" class="space-y-3">
                                <x-admin.input type="number" name="pin_position" :label="__('news.pin_position')" :value="$pin?->position ?? 1" min="1" max="{{ \App\Models\HomeSection::MAX_ITEMS }}" />
                                <x-admin.input type="datetime-local" name="pin_expires_at" :label="__('news.pin_until')" :value="$pin?->expires_at?->format('Y-m-d\TH:i')" :hint="__('news.pin_until_hint')" />
                            </div>
                        </fieldset>
                    @endcan
                </div>
            </x-admin.card>

            @if ($news->exists)
                @can('delete', $news)
                    <x-admin.button type="button" variant="ghost" class="w-full text-red-700! hover:bg-red-50!" x-data x-on:click="$dispatch('open-modal', 'delete')">{{ __('news.delete') }}</x-admin.button>
                @endcan
            @endif
        </div>
    </form>

    <div class="h-20 lg:hidden" aria-hidden="true"></div>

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
