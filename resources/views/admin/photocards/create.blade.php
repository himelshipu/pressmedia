@php
    $photo = $news->thumbnail?->url(1200);
    $logo = setting('logo');
    $config = [
        'url' => route('admin.photocards.store', $news->id),
        'name' => 'photocard-'.$news->id.'.png',
        'headline' => $news->title,
        'template' => $photo ? 'photo' : 'headline',
        'failed' => __('common.save_failed'),
    ];
    $host = (string) parse_url(url('/'), PHP_URL_HOST);
@endphp
<x-admin.layout :title="__('photocards.new')">
    <x-slot:actions>
        <x-admin.button variant="ghost" :href="route('admin.photocards.index')">{{ __('photocards.all') }}</x-admin.button>
    </x-slot:actions>

    <div x-data="photocard(@js($config))" class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,34rem)_minmax(0,1fr)]">
        {{-- Drawn at its real size and shrunk to fit. --}}
        <div x-ref="frame" class="relative aspect-square w-full overflow-hidden border border-neutral-200">
            <div class="absolute top-0 left-0 origin-top-left" x-bind:style="`transform: scale(${scale})`">
                <div x-ref="card" lang="bn" class="relative flex h-[1080px] w-[1080px] flex-col overflow-hidden bg-brand text-white">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="" x-show="template !== 'headline'"
                            x-bind:class="template === 'photo' ? 'absolute inset-0 h-full w-full' : 'h-[610px] w-full shrink-0'" class="object-cover">
                        <div x-show="template === 'photo'" class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-transparent"></div>
                    @endif

                    <div class="relative flex min-h-0 flex-1 flex-col px-[70px] pt-[44px]" x-bind:class="template === 'headline' ? 'justify-center' : 'justify-end'">
                        <span class="self-start rounded bg-white px-[20px] py-[4px] text-[28px] font-bold text-neutral-900">{{ $news->category->name }}</span>
                        <p x-text="headline" class="mt-[24px] font-serif leading-[1.4] font-bold"
                            x-bind:class="template === 'headline' ? 'text-[76px]' : 'text-[54px]'"></p>
                    </div>

                    <div class="relative mx-[70px] mt-[30px] flex h-[130px] shrink-0 items-center justify-between border-t-2 border-white/40">
                        @if ($logo)
                            <span class="rounded bg-white px-[18px] py-[10px]"><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logo) }}" alt="" class="h-[54px] w-auto"></span>
                        @else
                            <span class="font-serif text-[44px] font-bold whitespace-nowrap">{{ site_name() }}</span>
                        @endif
                        <span class="text-right text-[24px] leading-[1.6] whitespace-nowrap opacity-85">{{ \App\Support\BanglaDate::date($news->published_at ?? now()) }}<br>{{ $host }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-md space-y-4">
            <div>
                <label for="headline" class="block text-sm font-medium text-neutral-700">{{ __('photocards.headline') }}</label>
                <textarea id="headline" x-model="headline" rows="3" maxlength="200" data-bijoy class="form-control mt-1.5"></textarea>
            </div>
            <fieldset>
                <legend class="text-sm font-medium text-neutral-700">{{ __('photocards.template') }}</legend>
                <div class="mt-1.5 flex flex-wrap gap-2">
                    @foreach (\App\Models\Photocard::TEMPLATES as $template)
                        @if ($photo || $template === 'headline')
                            <button type="button" x-on:click="template = '{{ $template }}'" x-bind:aria-pressed="template === '{{ $template }}'"
                                class="min-h-10 rounded-md border border-neutral-300 px-3.5 text-sm font-semibold aria-pressed:border-neutral-900 aria-pressed:bg-neutral-900 aria-pressed:text-white">
                                {{ __('photocards.templates.'.$template) }}
                            </button>
                        @endif
                    @endforeach
                </div>
            </fieldset>
            <div class="flex flex-wrap gap-2">
                <x-admin.button type="button" x-on:click="make()" x-bind:disabled="busy">{{ __('photocards.save_download') }}</x-admin.button>
            </div>
            <p x-cloak x-show="saved" role="status" class="text-sm text-emerald-700">{{ __('photocards.saved') }}</p>
            <p x-cloak x-show="error" x-text="error" role="alert" class="text-sm text-red-600"></p>
        </div>
    </div>
</x-admin.layout>
