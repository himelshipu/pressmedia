@if ($galleries->isNotEmpty())
    <section>
        <x-site.section-header :title="$section->heading()" :url="route($type->route())" />
        <div class="row4 rows-sm">
            @foreach ($galleries as $gallery)
                <x-gallery.card :gallery="$gallery" />
            @endforeach
        </div>
    </section>
@endif
