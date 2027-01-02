<div class="masthead">
    <div class="wrap">
        <div>
            <x-site.logo />
            @if ($tagline = setting('tagline'))
                <div class="tag-line">{{ $tagline }}</div>
            @endif
        </div>
        <x-ad position="header" />
    </div>
</div>
