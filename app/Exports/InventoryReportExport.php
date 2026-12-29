<?php

// Tujuan file: ekspor Excel laporan inventaris (LAP-05).

namespace App\Exports;

class InventoryReportExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Inventaris';
    }
}
