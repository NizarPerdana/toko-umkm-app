<?php

// Tujuan file: ekspor Excel laporan mutasi stok (LAP-06).

namespace App\Exports;

class StockMovementExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Mutasi Stok';
    }
}
