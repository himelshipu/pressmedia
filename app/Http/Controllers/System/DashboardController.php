<?php

declare(strict_types=1);

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('system.dashboard', [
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
            ],
        ]);
    }
}
