@props(['section', 'news'])
@php
    $style = $section->style ?: 'big-left';
    $links = $style === 'list' ? [] : $section->category->children->where('is_active', true)->take(5)
        ->mapWithKeys(fn ($child) => [$child->name => route('category', $child->slug)])->all();
@endphp
<section {{ $attributes->class('min-w-0') }}>
    <x-home.header :title="$section->heading()" :url="route('category', $section->category->slug)" :links="$links" class="mb-5" />
    <x-home.body :news="$news" :style="$style" />
</section>
