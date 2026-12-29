<?php

// Tujuan file: ekspor Excel laporan arus kas (LAP-08).

namespace App\Exports;

class CashflowReportExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Arus Kas';
    }
}
