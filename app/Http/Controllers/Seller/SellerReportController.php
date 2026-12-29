<?php

// Tujuan file: laporan bisnis penjual (LAP-02 s.d. LAP-09).

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use App\Models\Category;
use App\Services\ReportService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class SellerReportController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    /** LAP-02. */
    public function sales(ReportFilterRequest $request): View
    {
        return $this->render('sales', $request);
    }

    /** LAP-03. */
    public function products(ReportFilterRequest $request): View
    {
        return $this->render('products', $request);
    }

    /** LAP-04. */
    public function categories(ReportFilterRequest $request): View
    {
        return $this->render('categories', $request);
    }

    /** LAP-05. */
    public function inventory(ReportFilterRequest $request): View
    {
        return $this->render('inventory', $request);
    }

    /** LAP-06. */
    public function stockMovements(ReportFilterRequest $request): View
    {
        return $this->render('stock-movements', $request);
    }

    /** LAP-07. */
    public function customers(ReportFilterRequest $request): View
    {
        return $this->render('customers', $request);
    }

    /** LAP-08. */
    public function cashflow(ReportFilterRequest $request): View
    {
        return $this->render('cashflow', $request);
    }

    /** LAP-09. */
    public function cancellations(ReportFilterRequest $request): View
    {
        return $this->render('cancellations', $request);
    }

    /** Tampilkan dataset; tabel layar dibagi per halaman, sedangkan total dan ekspor memakai seluruh data. */
    private function render(string $slug, ReportFilterRequest $request): View
    {
        $filter = $request->filter();
        $report = $this->reports->getDataset($slug, $filter, $request->user()->store->id);
        $rows = collect($report['rows']);
        $page = LengthAwarePaginator::resolveCurrentPage();

        return view('reports.show', [
            'report' => $report, 'area' => 'seller', 'filter' => $filter, 'options' => ['category' => Category::orderBy('name')->pluck('name', 'id')->all()],
            'rows' => new LengthAwarePaginator($rows->forPage($page, 25), $rows->count(), 25, $page, ['path' => $request->url(), 'query' => $request->query()]),
        ]);
    }
}
