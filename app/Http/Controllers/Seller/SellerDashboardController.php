<?php

// Tujuan file: dashboard KPI penjual (LAP-01).

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SellerDashboardController extends Controller
{
    /** KPI dan grafik disimpan 10 menit di cache; tombol Refresh Data menghapusnya. */
    public function index(ReportFilterRequest $request, ReportService $reports): View|RedirectResponse
    {
        $store = $request->user()->store;
        $filter = $request->filter();
        $key = "seller-dashboard:{$store->id}:{$filter['from']->format('Ymd')}:{$filter['to']->format('Ymd')}";

        if ($request->boolean('refresh')) {
            Cache::forget($key);

            return redirect()->route('seller.dashboard', $request->only('preset', 'from', 'to'))->with('success', 'Data dimuat ulang.');
        }

        $data = Cache::remember($key, 600, fn () => $reports->getSellerDashboard($store->id, $filter) + ['updated_at' => now()->format('H:i')]);

        return view('reports.dashboard', [
            'title' => 'Ringkasan toko', 'subtitle' => $store->name, 'route' => 'seller.dashboard', 'filter' => $filter,
            'kpi' => $data['kpi'], 'charts' => $data['charts'], 'updatedAt' => $data['updated_at'],
        ]);
    }
}
