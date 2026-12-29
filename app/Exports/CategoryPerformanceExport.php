<?php

// Tujuan file: ekspor Excel laporan penjualan per kategori (LAP-04).

namespace App\Exports;

class CategoryPerformanceExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Kategori';
    }
}
