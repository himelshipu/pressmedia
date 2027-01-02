<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Reports;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request, Reports $reports): View
    {
        $days = $request->integer('days') === 30 ? 30 : 7;

        return view('admin.analytics', [
            'days' => $days,
            'total' => $reports->total($days),
            'stories' => $reports->stories($days),
            'reporters' => $reports->reporters($days),
            'accounts' => $reports->accounts($days),
        ]);
    }
}
