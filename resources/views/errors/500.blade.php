{{-- Stands alone: no database, settings or built assets, any of which may be what failed. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __('errors.500.title') }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; text-align: center; font-family: system-ui, sans-serif; color: #111827; background: #fff; line-height: 1.8; }
        a { color: inherit; font-weight: 600; }
        @media (prefers-color-scheme: dark) { body { color: #f5f5f5; background: #0a0a0a; } }
    </style>
</head>
<body>
    <main>
        <h1>{{ __('errors.500.title') }}</h1>
        <p>{{ __('errors.500.text') }}</p>
        <a href="/">{{ __('errors.home') }}</a>
    </main>
</body>
</html>
