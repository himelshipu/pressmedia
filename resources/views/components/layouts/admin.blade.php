@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' | '.site_name() : site_name() }}</title>

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <x-brand-style />
    {{-- Before the first paint, so a folded sidebar does not jump. --}}
    <script>if (localStorage.getItem('rail') === '1') document.documentElement.classList.add('rail-collapsed')</script>
    @if ($favicon = setting('favicon'))
        <link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($favicon) }}">
    @endif
    <link rel="manifest" href="{{ route('app.manifest', [], false) }}">
    <link rel="apple-touch-icon" href="{{ route('app.icon', ['size' => 180, 'v' => \App\Support\AppIcon::version()], false) }}">
    <meta name="theme-color" content="#0e1621">
</head>
<body {{ $attributes->class('min-h-screen bg-page font-sans text-neutral-900 antialiased') }}>
    {{ $slot }}
</body>
</html>
