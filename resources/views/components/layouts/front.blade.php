@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | '.site_name() : site_name() }}</title>

    @foreach (['noto-sans-bengali-bengali', 'noto-serif-bengali-bengali'] as $font)
        <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset("resources/fonts/{$font}.woff2") }}" crossorigin>
    @endforeach

    @vite(['resources/css/front.css', 'resources/js/front.js'])
    <x-brand-style />
</head>
<body {{ $attributes->class('min-h-screen bg-white font-sans text-neutral-900 antialiased dark:bg-neutral-950 dark:text-neutral-100') }}>
    {{ $slot }}
</body>
</html>
