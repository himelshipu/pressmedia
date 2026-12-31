<x-layouts.site :ticker="false" :data-layout="$layout">
    <h1 class="sr-only">{{ site_name() }}</h1>

    @foreach ($rows as $row)
        @if ($row['kind'] === 'lead')
            <div class="shell py-6">
                @include('front.home.layouts.'.$layout, [
                    'news' => $row['blocks'][0]['news'],
                    'rail' => array_slice($row['blocks'], 1),
                ])
            </div>
        @elseif ($row['kind'] === 'columns')
            <div class="shell mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($row['blocks'] as $block)
                    <x-home.category :section="$block['section']" :news="$block['news']" />
                @endforeach
            </div>
        @else
            @php ['section' => $section, 'news' => $news] = $row['blocks'][0]; @endphp
            @if ($section->type === \App\Enums\SectionType::Breaking)
                <x-site.ticker :items="$news" />
            @else
                <div class="shell mt-10">
                    @if ($section->type === \App\Enums\SectionType::Category)
                        <x-home.category :section="$section" :news="$news" />
                    @elseif ($section->type === \App\Enums\SectionType::Event)
                        <x-home.event :section="$section" :news="$news" />
                    @else
                        <x-home.stories :section="$section" :news="$news" />
                    @endif
                </div>
            @endif
        @endif
    @endforeach
</x-layouts.site>
