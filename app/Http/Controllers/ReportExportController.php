<?php

// Tujuan file: unduhan laporan PDF dan Excel (EXP-01, EXP-02).

namespace App\Http\Controllers;

use App\Exports\CancellationReportExport;
use App\Exports\CashflowReportExport;
use App\Exports\CategoryPerformanceExport;
use App\Exports\CommissionReportExport;
use App\Exports\CustomerLoyaltyExport;
use App\Exports\InventoryReportExport;
use App\Exports\ProductPerformanceExport;
use App\Exports\ReconciliationExport;
use App\Exports\SalesReportExport;
use App\Exports\StockMovementExport;
use App\Exports\StoreGrowthExport;
use App\Http\Requests\ReportFilterRequest;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class ReportExportController extends Controller
{
    private const EXPORTS = [
        'sales' => SalesReportExport::class, 'products' => ProductPerformanceExport::class, 'categories' => CategoryPerformanceExport::class,
        'inventory' => InventoryReportExport::class, 'stock-movements' => StockMovementExport::class, 'customers' => CustomerLoyaltyExport::class,
        'cashflow' => CashflowReportExport::class, 'cancellations' => CancellationReportExport::class, 'stores' => StoreGrowthExport::class,
        'commissions' => CommissionReportExport::class, 'reconciliation' => ReconciliationExport::class,
    ];

    public function __construct(private ReportService $reports)
    {
    }

    /** Unduh laporan PDF. */
    public function exportPdf(ReportFilterRequest $request, string $slug): Response
    {
        [$dataset, $meta] = $this->prepare($request, $slug);

        return Pdf::loadView('reports.pdf', ['report' => $dataset, 'meta' => $meta])->setPaper('a4', 'landscape')->download($this->filename($slug, $dataset, 'pdf'));
    }

    /** Unduh laporan Excel. */
    public function exportExcel(ReportFilterRequest $request, string $slug): Response
    {
        [$dataset, $meta] = $this->prepare($request, $slug);

        return Excel::download(new (self::EXPORTS[$slug])($dataset, $meta), $this->filename($slug, $dataset, 'xlsx'));
    }

    /** Ambil dataset sesuai area. Penjual hanya bisa mengekspor laporan tokonya sendiri. */
    private function prepare(ReportFilterRequest $request, string $slug): array
    {
        $isAdmin = $request->routeIs('admin.*');
        abort_unless(isset(($isAdmin ? ReportService::ADMIN : ReportService::SELLER)[$slug]), 404);

        $store = $isAdmin ? null : $request->user()->store;
        $dataset = $this->reports->getDataset($slug, $request->filter(), $store?->id);
        $period = $dataset['filter']['from']->translatedFormat('d M Y').' - '.$dataset['filter']['to']->translatedFormat('d M Y');

        return [$dataset, [
            'owner' => $store?->name ?? 'TokoKita',
            'address' => $store ? "{$store->address}, {$store->city}" : 'Platform E-Commerce UMKM',
            'period' => isset($dataset['snapshot']) ? 'Posisi per '.now()->translatedFormat('d M Y H:i') : "Periode {$period}",
            'printed_by' => $request->user()->name,
        ]];
    }

    /** Nama berkas, mis. laporan-sales-20260101-20260131.pdf. */
    private function filename(string $slug, array $dataset, string $extension): string
    {
        return "laporan-{$slug}-{$dataset['filter']['from']->format('Ymd')}-{$dataset['filter']['to']->format('Ymd')}.{$extension}";
    }
}
