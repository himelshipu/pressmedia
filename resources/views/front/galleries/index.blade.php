<x-layouts.site :title="__('site.'.$type->route())">
    <div class="wrap mt">
        <x-site.section-header :title="__('site.'.$type->route())" />
        @if ($galleries->isEmpty())
            <p class="muted py-10 text-center">{{ __('site.no_galleries') }}</p>
        @else
            <div class="row4 rows-sm">
                @foreach ($galleries as $gallery)
                    <x-gallery.card :gallery="$gallery" />
                @endforeach
            </div>
            <x-site.pager :paginator="$galleries" />
        @endif
    </div>
</x-layouts.site>
