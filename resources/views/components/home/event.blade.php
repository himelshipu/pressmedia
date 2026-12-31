@props(['section', 'news'])
<section>
    <x-site.section-header :title="$section->heading()" :url="route('event', $section->event->slug)" />
    <x-home.body :news="$news" :style="$section->style ?: 'grid'" />
</section>
