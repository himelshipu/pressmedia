<?php

declare(strict_types=1);

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Jobs\PurgeCloudflare;
use App\Support\ContentCache;
use App\Support\Settings;
use App\Support\SiteUpdate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;

class MaintenanceController extends Controller
{
    public function update(SiteUpdate $update): RedirectResponse
    {
        return redirect()->route('system.dashboard')->with('update', $update->run());
    }

    public function clearCache(ContentCache $content, Settings $settings): RedirectResponse
    {
        $content->flush();
        $settings->flush();
        Artisan::call('view:clear');

        if (PurgeCloudflare::isConfigured()) {
            PurgeCloudflare::dispatch([]);
        }

        return redirect()->route('system.dashboard')->with('status', __('system.cleared'));
    }
}
