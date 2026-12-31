{{-- "Latest" or "Most read" standing on their own. --}}
@props(['section', 'news'])
<section>
    <x-site.section-header :title="$section->heading()" />
    <x-home.body :news="$news" />
</section>
