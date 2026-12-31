<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\InstallRequest;
use App\Support\Installer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstallController extends Controller
{
    public function __construct(private readonly Installer $installer)
    {
    }

    public function create(): View
    {
        return view('install.form', ['databaseError' => $this->installer->databaseError() !== null]);
    }

    public function store(InstallRequest $request): RedirectResponse
    {
        if ($this->installer->databaseError() !== null) {
            return back()->withInput($request->except($this->secrets()));
        }

        /** @var array<string, string> $data */
        $data = $request->validated();
        $this->installer->install($data);

        return redirect()->route('login')->with('status', __('install.done'));
    }

    /**
     * @return list<string>
     */
    private function secrets(): array
    {
        return ['superadmin_password', 'superadmin_password_confirmation', 'admin_password', 'admin_password_confirmation'];
    }
}
