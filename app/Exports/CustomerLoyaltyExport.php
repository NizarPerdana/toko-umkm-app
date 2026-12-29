<?php

// Tujuan file: ekspor Excel laporan pelanggan (LAP-07).

namespace App\Exports;

class CustomerLoyaltyExport extends BaseReportExport
{
    /** Nama lembar kerja. */
    public function title(): string
    {
        return 'Pelanggan';
    }
}
