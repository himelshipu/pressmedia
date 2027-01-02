@props(['title' => null, 'description' => null, 'image' => null, 'type' => 'website', 'canonical' => null, 'noindex' => false, 'schema' => [], 'published' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo :title="$title" :description="$description" :image="$image" :type="$type" :canonical="$canonical" :noindex="$noindex" :schema="$schema" :published="$published" />

    {{-- Applied before the first paint, so the page never flashes. --}}
    <script>
        try {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
            const scale = Number(localStorage.getItem('reading-scale'));
            if (scale) document.documentElement.style.setProperty('--reading-scale', scale);
        } catch {}
    </script>

    @foreach (['noto-sans-bengali-bengali-400', 'noto-serif-bengali-bengali-700'] as $font)
        <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset("resources/fonts/{$font}.woff2") }}" crossorigin>
    @endforeach

    @vite(['resources/css/front.css', 'resources/js/front.js'])
    <x-brand-style />
    @if ($favicon = setting('favicon'))
        <link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($favicon) }}">
        <link rel="apple-touch-icon" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($favicon) }}">
    @endif
</head>
<body {{ $attributes->class('site min-h-screen antialiased') }}>
    {{ $slot }}
</body>
</html>
