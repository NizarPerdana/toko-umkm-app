<?php

// Tujuan file: ekspor Excel laporan pertumbuhan toko (LAP-11).

namespace App\Exports;

class StoreGrowthExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Toko';
    }
}
