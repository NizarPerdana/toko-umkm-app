<?php

// Tujuan file: ekspor Excel laporan penjualan per periode (LAP-02).

namespace App\Exports;

class SalesReportExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Penjualan';
    }
}
