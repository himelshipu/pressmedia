@if (app(\App\Support\Impersonation::class)->active())
    <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 bg-amber-300 px-4 py-2 text-sm text-neutral-900">
        <span>{{ __('system.impersonating', ['name' => auth()->user()->name]) }}</span>
        <form method="POST" action="{{ route('system.leave') }}">
            @csrf
            <button type="submit" class="font-semibold underline underline-offset-2">{{ __('system.back') }}</button>
        </form>
    </div>
@endif
