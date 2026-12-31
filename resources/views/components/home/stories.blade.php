{{-- "Latest" or "Most read" standing on their own. --}}
@props(['section', 'news'])
<section>
    <x-home.header :title="$section->heading()" class="mb-5" />
    <x-home.body :news="$news" />
</section>
