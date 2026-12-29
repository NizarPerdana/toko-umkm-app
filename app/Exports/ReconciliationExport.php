<?php

// Tujuan file: ekspor Excel laporan rekonsiliasi (LAP-13).

namespace App\Exports;

class ReconciliationExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Rekonsiliasi';
    }
}
