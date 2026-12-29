<?php

// Tujuan file: laporan platform (LAP-11 s.d. LAP-13).

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use App\Models\Store;
use App\Services\ReportService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    /** LAP-11. */
    public function stores(ReportFilterRequest $request): View
    {
        return $this->render('stores', $request);
    }

    /** LAP-12. */
    public function commissions(ReportFilterRequest $request): View
    {
        return $this->render('commissions', $request);
    }

    /** LAP-13. */
    public function reconciliation(ReportFilterRequest $request): View
    {
        return $this->render('reconciliation', $request);
    }

    /** Tampilkan dataset; tabel layar dibagi per halaman, sedangkan total dan ekspor memakai seluruh data. */
    private function render(string $slug, ReportFilterRequest $request): View
    {
        // Performa penjual dibandingkan dalam 3 bulan terakhir, kecuali admin memilih periode lain.
        $filter = $request->filter($slug === 'stores' ? '3m' : '30d');
        $report = $this->reports->getDataset($slug, $filter);
        $rows = collect($report['rows']);
        $page = LengthAwarePaginator::resolveCurrentPage();

        return view('reports.show', [
            'report' => $report, 'area' => 'admin', 'filter' => $filter, 'options' => ['store_id' => Store::orderBy('name')->pluck('name', 'id')->all(), 'city' => Store::distinct()->orderBy('city')->pluck('city', 'city')->all()],
            'rows' => new LengthAwarePaginator($rows->forPage($page, 25), $rows->count(), 25, $page, ['path' => $request->url(), 'query' => $request->query()]),
        ]);
    }
}
