@php $url = route('reporter', [$reporter->id, $reporter->slug]); @endphp
<x-layouts.site :title="$reporter->name" :description="$reporter->designation">
    <div class="shell py-6">
        <x-site.breadcrumbs :items="[$reporter->name => null]" />

        <header class="mt-4 mb-8 flex flex-col items-center gap-5 rounded-xl border border-neutral-200 p-6 text-center sm:flex-row sm:text-left dark:border-neutral-800">
            <x-news.avatar :reporter="$reporter" :size="112" />
            <div class="min-w-0 flex-1">
                <h1 class="font-serif text-3xl font-bold">{{ $reporter->name }}</h1>
                <p class="text-neutral-500">
                    @if ($reporter->designation) {{ $reporter->designation }} <span aria-hidden="true">·</span> @endif
                    {{ __('site.report_count', ['count' => \App\Support\BanglaDate::digits($total)]) }}
                </p>
                @if ($reporter->bio)
                    <p class="mt-2 max-w-2xl leading-8">{{ $reporter->bio }}</p>
                @endif
                <div class="mt-3 flex flex-wrap justify-center gap-4 text-sm font-semibold text-brand-ink sm:justify-start">
                    @foreach (['Facebook' => $reporter->facebook, 'X' => $reporter->twitter] as $name => $link)
                        @if ($link)
                            <a href="{{ $link }}" target="_blank" rel="noopener me" class="hover:underline">{{ $name }}</a>
                        @endif
                    @endforeach
                    @if ($reporter->email_public)
                        <a href="mailto:{{ $reporter->email_public }}" class="hover:underline">{{ $reporter->email_public }}</a>
                    @endif
                </div>
            </div>
            <div x-data="share(@js($url), @js($reporter->name))">
                <button type="button" x-on:click="send()" class="rounded-md bg-brand px-5 py-2.5 font-semibold text-white hover:bg-brand-strong">
                    <span x-show="! copied">{{ __('site.share_profile') }}</span><span x-cloak x-show="copied">✓ {{ __('site.copied') }}</span>
                </button>
            </div>
        </header>

        <x-news.listing :news="$news" :latest="$latest" :title="__('site.reports')" />
    </div>
</x-layouts.site>
