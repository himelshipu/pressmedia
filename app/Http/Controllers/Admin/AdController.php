<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\AdPosition;
use App\Enums\AdType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdRequest;
use App\Models\Ad;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdController extends Controller
{
    public function index(): View
    {
        return view('admin.ads.index', [
            'ads' => Ad::query()
                ->select(['id', 'name', 'position', 'type', 'starts_at', 'ends_at', 'is_active'])
                ->orderByDesc('id')
                ->simplePaginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Ad(['is_active' => true, 'type' => AdType::Image, 'position' => AdPosition::Header]));
    }

    public function store(AdRequest $request): RedirectResponse
    {
        Ad::query()->create($request->attributesForSaving());

        return redirect()->route('admin.ads.index')->with('status', __('ads.saved'));
    }

    public function edit(Ad $ad): View
    {
        return $this->form($ad);
    }

    public function update(AdRequest $request, Ad $ad): RedirectResponse
    {
        $ad->update($request->attributesForSaving());

        return redirect()->route('admin.ads.index')->with('status', __('ads.saved'));
    }

    public function destroy(Ad $ad): RedirectResponse
    {
        $ad->delete();

        return redirect()->route('admin.ads.index')->with('status', __('ads.deleted'));
    }

    private function form(Ad $ad): View
    {
        $imageId = session()->getOldInput('image_id', $ad->image_id);

        $positions = [];

        foreach (AdPosition::cases() as $position) {
            $positions[$position->value] = $position->label();
        }

        return view('admin.ads.form', [
            'ad' => $ad,
            'positions' => $positions,
            'image' => $imageId ? Media::query()->find((int) $imageId) : null,
        ]);
    }
}
