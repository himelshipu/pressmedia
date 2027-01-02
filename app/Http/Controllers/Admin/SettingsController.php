<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\Category;
use App\Models\Page;
use App\Support\BrandImages;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Settings $settings): View
    {
        return view('admin.settings.edit', [
            'values' => $settings->forAdmin(),
            'categories' => Category::options(),
            'pages' => Page::query()->orderBy('title')->pluck('title', 'id'),
        ]);
    }

    public function update(SettingsRequest $request, Settings $settings, BrandImages $images): RedirectResponse
    {
        foreach (SettingsRequest::TEXT as $key) {
            $settings->set($key, $request->validated($key));
        }

        $settings->set('menu', array_map(
            fn (array $item): array => $item['type'] === 'link'
                ? Arr::only($item, ['type', 'label', 'url'])
                : ['type' => $item['type'], 'id' => (int) $item['id']],
            array_values($request->validated('menu')),
        ));

        foreach (['logo', 'favicon'] as $key) {
            $upload = $request->file($key);

            if ($upload || $request->boolean("remove_{$key}")) {
                $images->replace($key, $upload?->getPathname());
            }
        }

        return redirect()->route('admin.settings.edit')->with('status', __('settings.saved'));
    }
}
