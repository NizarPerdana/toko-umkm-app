<?php

// Tujuan file: ekspor Excel laporan produk terlaris (LAP-03).

namespace App\Exports;

class ProductPerformanceExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Produk';
    }
}
