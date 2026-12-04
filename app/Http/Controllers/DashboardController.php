<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, DashboardService $dashboardService): View
    {
        $validated = $request->validate([
            'month' => ['sometimes', 'required', 'integer', 'between:1,12'],
            'year' => ['sometimes', 'required', 'integer', 'between:1000,9999'],
        ]);

        $currentDate = now();

        $month = (int) ($validated['month'] ?? $currentDate->month);
        $year = (int) ($validated['year'] ?? $currentDate->year);

        $data = $dashboardService->getData($request->user(), $month, $year);

        return view('dashboard', [
            'month' => $month,
            'year' => $year,
            ...$data,
        ]);
    }
}