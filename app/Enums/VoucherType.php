<?php

// Tujuan file: enum jenis potongan voucher.

namespace App\Enums;

enum VoucherType: string
{
    case PERCENTAGE = 'percentage';
    case FIXED = 'fixed';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::PERCENTAGE => 'Persentase',
            self::FIXED => 'Nominal',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::PERCENTAGE => 'blue',
            self::FIXED => 'green',
        };
    }
}
