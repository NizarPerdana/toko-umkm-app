<?php

// Tujuan file: dashboard eksekutif platform (LAP-10).

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /** KPI dan grafik disimpan 10 menit di cache; tombol Refresh Data menghapusnya. */
    public function index(ReportFilterRequest $request, ReportService $reports): View|RedirectResponse
    {
        $filter = $request->filter('12m');
        $key = "admin-dashboard:{$filter['from']->format('Ymd')}:{$filter['to']->format('Ymd')}";

        if ($request->boolean('refresh')) {
            Cache::forget($key);

            return redirect()->route('admin.dashboard', $request->only('preset', 'from', 'to'))->with('success', 'Data dimuat ulang.');
        }

        $data = Cache::remember($key, 600, fn () => $reports->getAdminDashboard($filter) + ['updated_at' => now()->format('H:i')]);

        return view('reports.dashboard', [
            'title' => 'Ringkasan platform', 'subtitle' => 'Seluruh toko', 'route' => 'admin.dashboard', 'filter' => $filter,
            'kpi' => $data['kpi'], 'charts' => $data['charts'], 'updatedAt' => $data['updated_at'],
        ]);
    }
}
