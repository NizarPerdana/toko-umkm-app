<?php

// Tujuan file: ekspor Excel laporan pembatalan dan komplain (LAP-09).

namespace App\Exports;

class CancellationReportExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Pembatalan';
    }
}
