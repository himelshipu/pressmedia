<?php

declare(strict_types=1);

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemSettingsRequest;
use App\Models\News;
use App\Models\User;
use App\Support\Features;
use Illuminate\Foundation\Application;
use Illuminate\Support\Number;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Features $features): View
    {
        $values = [];

        foreach (SystemSettingsRequest::KEYS as $key) {
            $values[$key] = setting($key);
        }

        $disk = storage_path();

        return view('system.dashboard', [
            'values' => $values,
            'features' => $features->all(),
            'users' => User::query()
                ->select(['id', 'name', 'email', 'role', 'is_active', 'last_login_at'])
                ->orderBy('name')
                ->orderBy('id')
                ->simplePaginate(25),
            'information' => [
                'hosting' => config('pressmedia.hosting'),
                'environment' => app()->environment(),
                'php' => PHP_VERSION,
                'laravel' => Application::VERSION,
                'version' => config('pressmedia.version'),
                'news' => number_format(News::query()->count()),
                'disk' => Number::fileSize((int) disk_free_space($disk), 1).' / '.Number::fileSize((int) disk_total_space($disk), 1),
                // Backups arrive with T8.3.
                'backup' => __('system.no_backup'),
            ],
        ]);
    }
}
