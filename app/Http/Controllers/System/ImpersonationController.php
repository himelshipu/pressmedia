<?php

declare(strict_types=1);

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Impersonation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ImpersonationController extends Controller
{
    public function __construct(private readonly Impersonation $impersonation)
    {
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        /** @var User $impersonator */
        $impersonator = $request->user();

        abort_if($user->isSuperadmin() || ! $user->is_active, 404);

        $this->impersonation->start($impersonator, $user);

        return redirect()->route('admin.dashboard');
    }

    public function destroy(): RedirectResponse
    {
        return $this->impersonation->stop()
            ? redirect()->route('system.dashboard')
            : redirect()->route('login');
    }
}
