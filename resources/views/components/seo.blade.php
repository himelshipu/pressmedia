{{-- Everything a search engine or a social network reads from the head. --}}
@props(['title', 'description' => null, 'image' => null, 'type' => 'website', 'canonical' => null, 'noindex' => false, 'schema' => [], 'published' => null])
@php
    $page = (int) request()->query('page', '1');
    $canonical ??= url()->current().($page > 1 ? '?page='.$page : '');
    $description = $description ? \Illuminate\Support\Str::limit(trim(strip_tags($description)), 200) : (setting('tagline') ?: __('site.default_description', ['name' => site_name()]));
    $image = $image ? url($image) : null;
@endphp
<title>{{ $title ? $title.' | '.site_name() : site_name() }}</title>
@if ($description)
    <meta name="description" content="{{ $description }}">
@endif
@if ($noindex)
    <meta name="robots" content="noindex, follow">
@else
    <link rel="canonical" href="{{ $canonical }}">
@endif
<meta property="og:type" content="{{ $type }}">
<meta property="og:site_name" content="{{ site_name() }}">
<meta property="og:locale" content="bn_BD">
<meta property="og:title" content="{{ $title ?: site_name() }}">
<meta property="og:url" content="{{ $canonical }}">
@if ($description)
    <meta property="og:description" content="{{ $description }}">
@endif
@if ($image)
    <meta property="og:image" content="{{ $image }}">
@endif
@if ($published)
    <meta property="article:published_time" content="{{ $published }}">
@endif
<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
@if ($schema !== [])
    {{-- JSON_HEX_TAG keeps a headline from ever closing the script. --}}
    <script type="application/ld+json">{!! json_encode(['@'.'context' => 'https://schema.org', '@graph' => $schema], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
