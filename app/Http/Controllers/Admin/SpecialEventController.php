<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Events\HomepageChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SpecialEventRequest;
use App\Models\Media;
use App\Models\SpecialEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SpecialEventController extends Controller
{
    public function index(): View
    {
        return view('admin.events.index', [
            'events' => SpecialEvent::query()
                ->select(['id', 'name', 'slug', 'starts_at', 'ends_at', 'is_active'])
                ->withCount('news')
                ->orderByDesc('starts_at')
                ->simplePaginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new SpecialEvent(['is_active' => true, 'starts_at' => now()]));
    }

    public function store(SpecialEventRequest $request): RedirectResponse
    {
        SpecialEvent::query()->create($request->attributesForSaving());
        HomepageChanged::dispatch();

        return redirect()->route('admin.events.index')->with('status', __('events.saved'));
    }

    public function edit(SpecialEvent $event): View
    {
        return $this->form($event);
    }

    public function update(SpecialEventRequest $request, SpecialEvent $event): RedirectResponse
    {
        $event->update($request->attributesForSaving());
        HomepageChanged::dispatch();

        return redirect()->route('admin.events.index')->with('status', __('events.saved'));
    }

    /**
     * News keeps existing; only its link to the event is cleared.
     */
    public function destroy(SpecialEvent $event): RedirectResponse
    {
        $event->delete();
        HomepageChanged::dispatch();

        return redirect()->route('admin.events.index')->with('status', __('events.deleted'));
    }

    private function form(SpecialEvent $event): View
    {
        $bannerId = session()->getOldInput('banner_id', $event->banner_id);

        return view('admin.events.form', [
            'event' => $event,
            'banner' => $bannerId ? Media::query()->find((int) $bannerId) : null,
        ]);
    }
}
