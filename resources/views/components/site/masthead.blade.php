<div class="masthead">
    <div class="wrap">
        <div>
            <x-site.logo />
            @if ($tagline = setting('tagline'))
                <div class="tag-line">{{ $tagline }}</div>
            @endif
        </div>
        <x-site.ad :width="728" :height="90" />
    </div>
</div>
