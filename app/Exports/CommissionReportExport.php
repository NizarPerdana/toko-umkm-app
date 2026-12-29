<?php

// Tujuan file: ekspor Excel laporan transaksi dan komisi (LAP-12).

namespace App\Exports;

class CommissionReportExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Komisi';
    }
}
