@php use App\Enums\SectionType; @endphp
<x-layouts.site :ticker="false" :data-layout="$layout"
    :schema="[\App\Support\Seo\Schema::organization(), \App\Support\Seo\Schema::website()]">
    <h1 class="sr-only">{{ site_name() }}</h1>

    @foreach ($rows as $row)
        @php ['section' => $section, 'news' => $news] = $row['blocks'][0]; @endphp
        @if ($row['kind'] === 'lead')
            <div class="wrap">
                @include('front.home.layouts.'.$layout, ['news' => $news, 'rail' => array_slice($row['blocks'], 1)])
                <x-ad position="home_top" class="mt mx-auto" />
            </div>
        @elseif ($row['kind'] === 'columns')
            @php $side = count($row['blocks']) === 2; @endphp
            <div @class(['wrap mt cols-n', 'with-side' => $side]) style="--n: {{ $side ? 2 : 3 }}">
                @foreach ($row['blocks'] as $block)
                    <x-home.category :section="$block['section']" :news="$block['news']" />
                @endforeach
                @if ($side)
                    <aside>
                        <x-ad position="home_side" />
                        <x-news.reporters :reporters="$reporters" :title="__('site.reporter')" class="mt-7" />
                    </aside>
                @endif
            </div>
        @elseif ($section->type === SectionType::Breaking)
            <x-site.ticker :items="$news" />
        @elseif ($section->type->gallery())
            <div class="wrap mt">
                <x-home.galleries :section="$section" />
            </div>
        @elseif ($section->type === SectionType::Event && $section->style === 'banner')
            <x-site.event-band :event="$section->event" :title="$section->heading()" />
        @else
            <div class="wrap mt">
                @if ($section->type === SectionType::Category)
                    <x-home.category :section="$section" :news="$news" />
                @elseif ($section->type === SectionType::Event)
                    <x-home.event :section="$section" :news="$news" />
                @else
                    <x-home.stories :section="$section" :news="$news" />
                @endif
            </div>
        @endif
    @endforeach
</x-layouts.site>
