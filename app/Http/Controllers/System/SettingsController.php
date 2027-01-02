<?php

declare(strict_types=1);

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemSettingsRequest;
use App\Support\Features;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    public function __invoke(SystemSettingsRequest $request, Settings $settings, Features $features): RedirectResponse
    {
        foreach (SystemSettingsRequest::KEYS as $key) {
            $value = $request->validated($key);
            $settings->set($key, $key === 'user_limit' && $value !== null ? (int) $value : $value);
        }

        $chosen = [];

        foreach (array_keys($features->all()) as $feature) {
            $chosen[$feature] = $request->boolean("features.{$feature}");
        }

        $settings->set('features', $chosen);

        return redirect()->route('system.dashboard')->with('status', __('system.saved'));
    }
}
