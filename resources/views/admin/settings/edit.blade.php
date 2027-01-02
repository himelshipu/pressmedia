@php
    $value = fn (string $key) => $values[$key] ?? null;
    $menu = array_values((array) old('menu', $values['menu'] ?? []));
    $file = fn (string $key) => ($path = $value($key)) ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
@endphp
<x-admin.layout :title="__('settings.title')">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-10">
        @csrf @method('PUT')

        @if ($errors->any())
            <x-admin.alert type="error">{{ $errors->first() }}</x-admin.alert>
        @endif

        <x-admin.card :title="__('settings.identity')">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="site_name" :label="__('settings.site_name')" :value="$value('site_name') ?? site_name()" required maxlength="100" data-bijoy />
                <x-admin.input name="tagline" :label="__('settings.tagline')" :value="$value('tagline')" maxlength="150" data-bijoy />
                @foreach (['logo', 'favicon'] as $key)
                    <div class="space-y-2">
                        <x-admin.input type="file" :name="$key" :label="__('settings.'.$key)" :hint="__('settings.'.$key.'_hint')" accept="image/jpeg,image/png,image/webp" />
                        @if ($file($key))
                            <img src="{{ $file($key) }}" alt="" class="h-10 w-auto max-w-full">
                            <x-admin.checkbox :name="'remove_'.$key" :label="__('settings.remove')" />
                        @endif
                    </div>
                @endforeach
            </div>
        </x-admin.card>

        <x-admin.card :title="__('settings.contact')">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.input name="editor_name" :label="__('settings.editor_name')" :value="$value('editor_name')" maxlength="100" data-bijoy />
                <x-admin.input name="publisher_name" :label="__('settings.publisher_name')" :value="$value('publisher_name')" maxlength="100" data-bijoy />
                <x-admin.input name="contact_address" :label="__('settings.contact_address')" :value="$value('contact_address')" maxlength="255" data-bijoy />
                <x-admin.input name="contact_phone" :label="__('settings.contact_phone')" :value="$value('contact_phone')" maxlength="100" />
                @foreach (['facebook_url' => 'Facebook', 'youtube_url' => 'YouTube', 'x_url' => 'X', 'instagram_url' => 'Instagram'] as $key => $network)
                    <x-admin.input type="url" :name="$key" :label="$network" :value="$value($key)" maxlength="255" placeholder="https://" />
                @endforeach
            </div>
        </x-admin.card>

        @feature('prayer_time')
            <x-admin.card :title="__('settings.prayer')">
                <x-admin.select name="prayer_city" :label="__('settings.prayer_city')" :value="\App\Support\Prayer\PrayerTimes::city()"
                    :options="collect(array_keys(config('pressmedia.prayer.cities')))->mapWithKeys(fn (string $city) => [$city => ucfirst($city)])->all()" />
            </x-admin.card>
        @else
            <input type="hidden" name="prayer_city" value="{{ $value('prayer_city') }}">
        @endfeature

        <x-admin.card :title="__('settings.menu')">
            <div x-data="menuBuilder(@js($menu))">
                <p class="text-sm text-neutral-500">{{ __('settings.menu_hint') }}</p>
                <ul class="mt-3">
                    <template x-for="(item, index) in items" x-bind:key="item.key">
                        <li class="flex flex-wrap items-center gap-2 border-b border-neutral-100 py-2">
                            <input type="hidden" x-bind:name="`menu[${index}][type]`" x-bind:value="item.type">
                            <span class="w-20 text-xs font-semibold text-neutral-500" x-text="@js(__('settings.menu_types'))[item.type]"></span>
                            <template x-if="item.type === 'category'">
                                <select x-bind:name="`menu[${index}][id]`" x-model="item.id" class="form-control min-w-0 flex-1" aria-label="{{ __('news.category') }}">
                                    <option value="">{{ __('news.choose_category') }}</option>
                                    @foreach ($categories as $id => $name)
                                        <option value="{{ $id }}" x-bind:selected="item.id == {{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </template>
                            <template x-if="item.type === 'page'">
                                <select x-bind:name="`menu[${index}][id]`" x-model="item.id" class="form-control min-w-0 flex-1" aria-label="{{ __('settings.menu_types.page') }}">
                                    <option value="">{{ __('settings.choose_page') }}</option>
                                    @foreach ($pages as $id => $title)
                                        <option value="{{ $id }}" x-bind:selected="item.id == {{ $id }}">{{ $title }}</option>
                                    @endforeach
                                </select>
                            </template>
                            <template x-if="item.type === 'link'">
                                <div class="flex min-w-0 flex-1 flex-wrap gap-2">
                                    <input x-bind:name="`menu[${index}][label]`" x-model="item.label" maxlength="50" class="form-control sm:w-40!" placeholder="{{ __('settings.link_label') }}" aria-label="{{ __('settings.link_label') }}" data-bijoy>
                                    <input x-bind:name="`menu[${index}][url]`" x-model="item.url" maxlength="255" class="form-control min-w-0 flex-1" placeholder="https://" aria-label="{{ __('settings.link_url') }}">
                                </div>
                            </template>
                            <div class="ml-auto flex">
                                <button type="button" x-on:click="move(index, -1)" class="rounded p-2 text-neutral-500 hover:bg-neutral-100" aria-label="{{ __('settings.up') }}"><x-admin.icon name="up" class="size-4!" /></button>
                                <button type="button" x-on:click="move(index, 1)" class="rounded p-2 text-neutral-500 hover:bg-neutral-100" aria-label="{{ __('settings.down') }}"><x-admin.icon name="down" class="size-4!" /></button>
                                <button type="button" x-on:click="items.splice(index, 1)" class="rounded p-2 text-neutral-500 hover:bg-neutral-100" aria-label="{{ __('settings.remove') }}"><x-admin.icon name="close" class="size-4!" /></button>
                            </div>
                        </li>
                    </template>
                </ul>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach (['category', 'page', 'link'] as $type)
                        <x-admin.button type="button" variant="secondary" x-on:click="add('{{ $type }}')">+ {{ __('settings.menu_types.'.$type) }}</x-admin.button>
                    @endforeach
                </div>
            </div>
        </x-admin.card>

        <x-admin.card :title="__('settings.footer')">
            <div class="space-y-3">
                <x-admin.textarea name="footer_text" :label="__('settings.footer_text')" :value="$value('footer_text')" rows="2" maxlength="500" data-bijoy />
                <p class="text-sm text-neutral-500">
                    <a href="{{ route('admin.pages.index') }}" class="font-semibold text-brand underline">{{ __('settings.edit_pages') }}</a>
                </p>
            </div>
        </x-admin.card>

        <x-admin.button>{{ __('common.save') }}</x-admin.button>
    </form>
</x-admin.layout>
