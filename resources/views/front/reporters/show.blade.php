@php $url = route('reporter', [$reporter->id, $reporter->slug]); @endphp
<x-layouts.site :title="$reporter->name" :description="$reporter->designation" type="profile" :image="$reporter->photoUrl()"
    :schema="[\App\Support\Seo\Schema::person($reporter), \App\Support\Seo\Schema::breadcrumbs([$reporter->name => $url])]">
    <div class="wrap">
        <div class="chead">
            <x-site.breadcrumbs :items="[$reporter->name => null]" />
        </div>

        <header class="rep flex-wrap">
            <x-news.avatar :reporter="$reporter" :size="76" />
            <div class="who">
                <h1 class="text-[30px]">{{ $reporter->name }}</h1>
                <p class="muted">
                    @if ($reporter->designation) {{ $reporter->designation }} <span aria-hidden="true">·</span> @endif
                    {{ __('site.report_count', ['count' => \App\Support\BanglaDate::digits($total)]) }}
                </p>
                @if ($reporter->bio)
                    <p class="mt-2 max-w-2xl leading-8">{{ $reporter->bio }}</p>
                @endif
                <div class="cat mt-2 flex flex-wrap gap-4">
                    @foreach (['Facebook' => $reporter->facebook, 'X' => $reporter->twitter] as $name => $link)
                        @if ($link)
                            <a href="{{ $link }}" target="_blank" rel="noopener me">{{ $name }}</a>
                        @endif
                    @endforeach
                    @if ($reporter->email_public)
                        <a href="mailto:{{ $reporter->email_public }}">{{ $reporter->email_public }}</a>
                    @endif
                </div>
            </div>
            <div x-data="share(@js($url), @js($reporter->name))">
                <button type="button" x-on:click="send()" class="btn">
                    <span x-show="! copied">{{ __('site.share_profile') }}</span><span x-cloak x-show="copied">✓ {{ __('site.copied') }}</span>
                </button>
            </div>
        </header>

        <x-news.listing :news="$news" :title="__('site.reports')">
            <x-news.ranked :items="$latest" :title="__('site.latest')" />
        </x-news.listing>
    </div>
</x-layouts.site>
