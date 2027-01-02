{{-- docs/design/admin/html/news-editor.html --}}
@php
    $user = auth()->user();
    $state = $news->exists ? $news->state() : 'draft';
    $isDraft = $state === 'draft';
    $tags = old('tags', $news->exists ? $news->tags->pluck('name')->all() : []);
    $suggest = route('admin.tags.suggest');
    $savedAt = $news->exists ? $news->updated_at : null;
    $publishAt = old('published_at', $news->published_at?->format('Y-m-d\TH:i'));
    $schedule = $errors->has('published_at') || old('published_at') || ! $isDraft || (bool) $news->published_at?->isFuture();
    $canCard = feature('photocard') && $user->can('photocards.create');
    $seoOpen = $errors->hasAny(['slug', 'excerpt', 'meta_title', 'meta_description']);
    $pinUntil = old('pin_expires_at', $pin?->expires_at?->format('Y-m-d\TH:i'));
    $label = 'block text-xs font-semibold tracking-[0.6px] text-neutral-500 uppercase';
    $line = 'block w-full resize-none overflow-hidden bg-transparent py-1.5 outline-none placeholder:text-neutral-300';
    $top = 'btn btn-secondary btn-sm h-10! text-neutral-700';
@endphp
<x-admin.layout :title="$news->exists ? __('news.edit') : __('news.write')" bare :tabbar="false">
    <form method="POST" action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}"
        x-data="newsForm" x-on:input="dirty = true; score()" x-on:change="dirty = true; score()" x-on:submit="submitting($event)"
        x-on:keydown.window="shortcut($event)" x-on:keydown.enter="ignoreEnter($event)" x-on:beforeunload.window="warn($event)">
        @csrf
        @if ($news->exists) @method('PUT') @endif

        <div class="sticky top-0 z-20 flex flex-wrap items-center justify-between gap-3 border-b border-neutral-200 bg-white px-4 py-3.5 md:px-9">
            <div class="flex min-w-0 items-center gap-3.5">
                <a href="{{ route('admin.news.index') }}" class="flex items-center gap-1.5 font-medium text-neutral-600 hover:text-neutral-900">
                    <x-admin.icon name="back" class="size-4!" /> {{ __('news.title') }}
                </a>
                <span class="text-neutral-300 max-sm:hidden" aria-hidden="true">/</span>
                <h1 class="font-semibold max-sm:sr-only">{{ $news->exists ? __('news.edit') : __('news.write') }}</h1>
                <x-admin.badge :color="['published' => 'green', 'scheduled' => 'blue', 'draft' => 'gray'][$state]">{{ __('news.states.'.$state) }}</x-admin.badge>
                <span x-cloak x-show="dirty" class="truncate text-[13px] text-amber-700">{{ __('news.unsaved') }}</span>
                @if ($savedAt)
                    <span x-show="! dirty" class="truncate text-[13px] text-neutral-500">{{ __('news.saved_at', ['time' => $savedAt->format($savedAt->isToday() ? 'g:i A' : 'j M, g:i A')]) }}</span>
                @endif
            </div>

            {{-- On phones these sit at the bottom, under the thumb. --}}
            <div class="flex gap-2.5 max-md:fixed max-md:inset-x-0 max-md:bottom-0 max-md:z-20 max-md:border-t max-md:border-neutral-200 max-md:bg-white max-md:p-3 max-md:pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                {{-- "Save" comes before the others so that it is the form's default button. --}}
                @if ($isDraft)
                    <button type="submit" name="action" value="save" data-shortcut="save" class="{{ $top }} order-2 max-md:flex-1">
                        {{ __('news.save_draft') }} <span class="text-xs font-medium text-neutral-500 max-md:hidden">{{ __('news.ctrl_s') }}</span>
                    </button>
                    <button type="submit" name="action" value="publish" data-shortcut="publish" class="btn btn-primary btn-sm order-3 h-10! px-5! font-bold max-md:flex-1">
                        {{ __('news.publish') }} <span class="text-xs font-medium opacity-70 max-md:hidden">{{ __('news.ctrl_enter') }}</span>
                    </button>
                @else
                    <button type="submit" name="action" value="save" data-shortcut="save publish" class="btn btn-primary btn-sm order-3 h-10! px-5! font-bold max-md:flex-1">
                        {{ __('news.update') }} <span class="text-xs font-medium opacity-70 max-md:hidden">{{ __('news.ctrl_s') }}</span>
                    </button>
                    <button type="submit" name="action" value="unpublish" class="{{ $top }} order-2">{{ __('news.unpublish') }}</button>
                @endif
                <button type="submit" data-preview formaction="{{ route('admin.news.preview', $news->exists ? $news : null) }}" formtarget="_blank" formnovalidate class="{{ $top }} order-1">{{ __('news.preview') }}</button>
            </div>
        </div>

        <div class="flex flex-col gap-4 p-4 max-md:pb-28 md:gap-6 md:px-9 md:pt-6 md:pb-10 xl:flex-row xl:items-start">
            <div class="min-w-0 flex-1">
                <x-admin.flash />
                @if ($errors->any())
                    <x-admin.alert type="error" class="mb-4">{{ $errors->first() }}</x-admin.alert>
                @endif

                <article class="card px-4 pt-5 pb-7 sm:px-8 sm:pt-9 sm:pb-11 2xl:px-12">
                    <div class="mx-auto max-w-[46rem]">
                        <label for="shoulder" class="{{ $label }}">{{ __('news.shoulder') }}</label>
                        <input id="shoulder" type="text" name="shoulder" value="{{ old('shoulder', $news->shoulder) }}" maxlength="255" data-bijoy
                            class="{{ $line }} font-bn text-base font-semibold text-brand">

                        <label for="title" class="{{ $label }} mt-2.5">{{ __('news.headline') }}</label>
                        <textarea id="title" name="title" rows="1" maxlength="255" data-bijoy data-single required x-init="grow($el)" x-on:input="grow($el)"
                            class="{{ $line }} font-serif text-[26px] leading-[1.35] font-bold sm:text-[34px]">{{ old('title', $news->title) }}</textarea>
                        <p aria-live="polite" class="min-h-5 text-right text-xs font-medium" x-bind:class="headlineFit === 'good' ? 'text-emerald-700' : 'text-amber-700'">
                            @foreach (['short', 'good', 'long'] as $fit)
                                <span x-cloak x-show="headlineFit === '{{ $fit }}'">{{ \Illuminate\Support\Str::before(__('news.headline_fit.'.$fit), ':count') }}<span x-text="headline"></span>{{ \Illuminate\Support\Str::after(__('news.headline_fit.'.$fit), ':count') }}</span>
                            @endforeach
                        </p>

                        <label for="sub_title" class="{{ $label }} mt-2.5">{{ __('news.sub_title') }}</label>
                        <textarea id="sub_title" name="sub_title" rows="1" maxlength="255" data-bijoy data-single x-init="grow($el)" x-on:input="grow($el)"
                            class="{{ $line }} border-b border-rule pb-[18px] font-bn text-lg leading-[1.65] text-neutral-700">{{ old('sub_title', $news->sub_title) }}</textarea>

                        <x-admin.editor name="body" :label="__('news.body')" :value="$news->body?->body" />
                    </div>
                </article>
            </div>

            <aside class="grid items-start gap-4 md:grid-cols-2 xl:w-[320px] xl:shrink-0 xl:grid-cols-1 2xl:w-[360px]">
                <section class="card space-y-3.5 p-[18px]" x-data="{ schedule: @js($schedule), reporter: @js((string) old('reporter_id', $news->reporter_id)) }">
                    <h2 class="font-bold">{{ __('news.publishing') }}</h2>
                    <div class="segmented flex!" role="group" aria-label="{{ __('news.when') }}">
                        <button type="button" class="flex-1" x-on:click="schedule = false" x-bind:aria-pressed="! schedule">{{ __('news.now') }}</button>
                        <button type="button" class="flex-1" x-on:click="schedule = true" x-bind:aria-pressed="schedule">{{ __('news.schedule') }}</button>
                    </div>
                    <div x-show="schedule" @unless ($schedule) x-cloak @endunless>
                        <x-admin.input type="datetime-local" name="published_at" :label="__('news.publish_at')" :value="$publishAt" x-bind:disabled="! schedule" />
                    </div>
                    <x-admin.select name="category_id" :label="__('news.category')" :options="$categories" :value="$news->category_id" :placeholder="__('news.choose_category')" required />
                    <x-admin.field id="reporter_id" :label="__('news.reporter')" error-key="reporter_id">
                        <select id="reporter_id" name="reporter_id" x-model="reporter" data-hint="{{ __('news.or_byline') }}" class="form-control">
                            <option value="">{{ __('news.no_reporter') }}</option>
                            @foreach ($reporters as $reporter)
                                <option value="{{ $reporter->id }}" data-avatar="{{ $reporter->photoUrl() }}" @selected((string) old('reporter_id', $news->reporter_id) === (string) $reporter->id)>{{ $reporter->name }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <div x-show="! reporter">
                        <input type="text" name="byline_text" value="{{ old('byline_text', $news->byline_text) }}" maxlength="100" data-bijoy
                            placeholder="{{ __('news.or_byline') }}" aria-label="{{ __('news.byline') }}" class="form-control">
                    </div>
                    @if ($events !== null && $events->isNotEmpty())
                        <x-admin.select name="event_id" :label="__('news.event')" :options="$events" :value="$news->event_id" :placeholder="__('news.no_event')" />
                    @endif
                </section>

                <section class="card p-[18px]">
                    <x-admin.media-picker name="thumbnail_id" :label="__('news.main_picture')" :media="$thumbnail" card />
                    <input type="text" name="thumbnail_caption" value="{{ old('thumbnail_caption', $news->thumbnail_caption) }}" maxlength="255" data-bijoy
                        placeholder="{{ __('news.caption') }}" aria-label="{{ __('news.caption') }}" class="form-control mt-2.5 font-bn text-[13px]">
                    @if ($canCard)
                        <button type="submit" name="then" value="photocard"
                            class="mt-2.5 h-[38px] w-full cursor-pointer rounded-[9px] border border-dashed border-slate-300 bg-slate-50 font-semibold text-brand hover:border-brand">{{ __('news.make_photocard') }}</button>
                    @endif
                </section>

                <section class="card space-y-3 p-[18px]" x-data="{ breaking: @js((bool) old('is_breaking', $news->is_breaking)) }">
                    <h2 class="font-bold">{{ __('news.show_as') }}</h2>
                    <x-admin.checkbox name="is_breaking" :label="__('news.breaking')" :description="__('news.breaking_hint')" :checked="$news->is_breaking" x-model="breaking" />
                    @if (feature('webpush') && $user->can('push.send'))
                        <div x-show="breaking" x-cloak class="border-l-2 border-rule pl-3">
                            <x-admin.checkbox name="send_push" :label="__('news.send_push')" :checked="! $news->exists || $news->send_push" />
                        </div>
                    @endif
                    <x-admin.checkbox name="is_lead" :label="__('news.lead')" :description="__('news.lead_hint')" :checked="$news->is_lead" />
                    @feature('live')
                        <x-admin.checkbox name="is_live" :label="__('news.live_page')" :description="__('news.live_hint')" :checked="$news->is_live" />
                        @if ($news->exists && $news->is_live)
                            <a href="{{ route('admin.news.live', $news) }}" class="block text-[13px] font-semibold text-brand">{{ __('live.manage') }} →</a>
                        @endif
                    @endfeature

                    @can('homepage.pin')
                        <div class="border-t border-rule pt-3 text-[13px]" x-data="{
                            open: @js($errors->hasAny(['pin_section', 'pin_position', 'pin_expires_at'])),
                            section: @js((string) old('pin_section', $pin?->home_section_id)),
                            position: @js((string) old('pin_position', $pin?->position ?? 1)),
                            until: @js((string) $pinUntil),
                            names: @js($pinSections),
                            get summary() {
                                if (! this.section) return @js(__('news.pin_none'));
                                const hours = this.until ? Math.max(1, Math.round((new Date(this.until) - Date.now()) / 3600000)) : 0;
                                return @js(__('news.pin_summary'))
                                    .replace(':section', this.names[this.section] ?? '')
                                    .replace(':position', this.position || 1)
                                    .replace(':until', hours ? @js(__('news.pin_hours')).replace(':count', hours) : @js(__('news.pin_no_end')));
                            },
                        }">
                            <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open" class="w-full cursor-pointer text-left">
                                <b class="font-semibold">{{ __('news.pin_label') }}</b> <span x-text="summary"></span>
                            </button>
                            <div x-cloak x-show="open" class="mt-3 space-y-3 text-sm">
                                <x-admin.select name="pin_section" :label="__('news.pin')" :options="$pinSections" :value="$pin?->home_section_id" :placeholder="__('news.not_pinned')" x-model="section" />
                                <div x-show="section" class="space-y-3">
                                    <x-admin.input type="number" name="pin_position" :label="__('news.pin_position')" :value="$pin?->position ?? 1" min="1" max="{{ \App\Models\HomeSection::MAX_ITEMS }}" x-model="position" />
                                    <x-admin.input type="datetime-local" name="pin_expires_at" :label="__('news.pin_until')" :value="$pin?->expires_at?->format('Y-m-d\TH:i')" :hint="__('news.pin_until_hint')" x-model="until" />
                                </div>
                            </div>
                        </div>
                    @endcan
                </section>

                <section class="card p-[18px]">
                    <div class="flex items-center gap-3.5">
                        <div class="flex size-[52px] shrink-0 items-center justify-center rounded-full border-[5px] font-bold"
                            x-bind:class="{ good: 'border-emerald-500', fair: 'border-amber-500', poor: 'border-red-500' }[seo.level]"><span x-text="seo.passed + '/5'"></span></div>
                        <div>
                            <p class="font-bold" x-text="@js(__('news.score'))[seo.level]"></p>
                            <p class="text-[13px] text-neutral-500" x-text="seo.passed === 5 ? @js(__('news.left.none')) : (seo.passed === 4 ? @js(__('news.left.one')) : (5 - seo.passed) + ' ' + @js(__('news.left.many')))"></p>
                        </div>
                    </div>
                    <ul class="mt-3 space-y-[7px] text-[13px]" aria-label="{{ __('news.seo_score') }}">
                        @foreach (array_keys(__('news.checks_done')) as $check)
                            <li x-bind:class="seo.checks.{{ $check }} ? 'text-emerald-700' : 'text-amber-700'"
                                x-text="seo.checks.{{ $check }} ? '✓ ' + @js(__('news.checks_done.'.$check)) : '○ ' + @js(__('news.checks_todo.'.$check))"></li>
                        @endforeach
                    </ul>
                    <details class="mt-3 border-t border-rule pt-3" @if ($seoOpen) open @endif>
                        <summary class="cursor-pointer text-[13px] font-semibold text-brand">{{ __('news.seo') }}</summary>
                        <div class="mt-3 space-y-3">
                            <x-admin.textarea name="excerpt" :label="__('news.excerpt')" :value="$news->excerpt" :hint="__('news.excerpt_hint')" rows="3" maxlength="500" data-bijoy />
                            <x-admin.input name="slug" :label="__('news.slug')" :value="$news->slug" :hint="__('news.slug_hint')" maxlength="150" />
                            <x-admin.input name="meta_title" :label="__('news.meta_title')" :value="$news->meta_title" maxlength="255" data-bijoy />
                            <x-admin.textarea name="meta_description" :label="__('news.meta_description')" :value="$news->meta_description" rows="3" maxlength="500" data-bijoy />
                        </div>
                    </details>
                </section>

                <section class="card p-[18px]" x-data="tagInput(@js(array_values($tags)), @js($suggest))" x-on:collect-tags.window="add()">
                    <h2 class="mb-2.5 font-bold">{{ __('news.tags') }}</h2>
                    <div class="flex flex-wrap items-center gap-1.5 font-bn text-[13px]">
                        <template x-for="(tag, index) in tags" x-bind:key="tag">
                            <span class="flex items-center gap-1 rounded-full bg-neutral-100 py-1 pr-1.5 pl-2.5">
                                <span x-text="tag"></span>
                                <input type="hidden" name="tags[]" x-bind:value="tag">
                                <button type="button" x-on:click="remove(index)" class="cursor-pointer px-0.5 text-neutral-500 hover:text-red-700" x-bind:aria-label="@js(__('news.remove_tag')) + ' ' + tag">×</button>
                            </span>
                        </template>
                        <input type="text" x-model="entry" list="tag-options" maxlength="100" autocomplete="off" data-bijoy
                            x-on:input.debounce.250ms="suggest()" x-on:keydown.enter.prevent="add()" x-on:keydown="comma($event)" x-on:blur="add()"
                            class="min-w-24 flex-1 bg-transparent px-1.5 py-1 font-sans outline-none" placeholder="{{ __('news.add_tag') }}" aria-label="{{ __('news.tags_hint') }}">
                        <datalist id="tag-options">
                            <template x-for="option in options" x-bind:key="option"><option x-bind:value="option"></option></template>
                        </datalist>
                    </div>
                </section>

                @if ($news->exists)
                    @can('delete', $news)
                        <button type="button" x-data x-on:click="$dispatch('open-modal', 'delete')" class="cursor-pointer justify-self-start px-1 font-semibold text-red-700 hover:underline">{{ __('news.delete') }}</button>
                    @endcan
                @endif
            </aside>
        </div>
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
