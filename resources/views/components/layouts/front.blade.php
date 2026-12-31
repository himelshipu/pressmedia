@props(['title' => null, 'description' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | '.site_name() : site_name() }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif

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

    @foreach (['noto-sans-bengali-bengali', 'noto-serif-bengali-bengali'] as $font)
        <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset("resources/fonts/{$font}.woff2") }}" crossorigin>
    @endforeach

    @vite(['resources/css/front.css', 'resources/js/front.js'])
    <x-brand-style />
</head>
<body {{ $attributes->class('min-h-screen bg-white font-sans text-ink antialiased dark:bg-neutral-950 dark:text-neutral-100') }}>
    {{ $slot }}
</body>
</html>
