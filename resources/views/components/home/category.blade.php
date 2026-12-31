@props(['section', 'news'])
@php
    $style = $section->style ?: 'big-left';
    $links = in_array($style, ['list', 'opinion'], true) ? [] : $section->category->children->where('is_active', true)->take(5)
        ->mapWithKeys(fn ($child) => [$child->name => route('category', $child->slug)])->all();
@endphp
<section {{ $attributes->class('min-w-0') }}>
    <x-site.section-header :title="$section->heading()" :url="route('category', $section->category->slug)" :links="$links" :short="in_array($style, ['list', 'opinion'], true)" />
    <x-home.body :news="$news" :style="$style" />
</section>
