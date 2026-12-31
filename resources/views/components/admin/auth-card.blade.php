@props(['title', 'intro' => null])
<x-layouts.admin :title="$title">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-sm">
            <p class="text-center font-serif text-2xl font-bold">{{ site_name() }}</p>

            <div class="mt-6 rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm sm:p-8">
                <h1 class="text-xl font-semibold">{{ $title }}</h1>
                @if ($intro)
                    <p class="mt-1 text-sm text-neutral-600">{{ $intro }}</p>
                @endif

                @if (session('status'))
                    <x-admin.alert class="mt-4">{{ session('status') }}</x-admin.alert>
                @endif

                <div class="mt-6">{{ $slot }}</div>
            </div>
        </div>
    </main>
</x-layouts.admin>
