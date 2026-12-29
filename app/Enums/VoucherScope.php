<?php

// Tujuan file: enum lingkup voucher.

namespace App\Enums;

enum VoucherScope: string
{
    case STORE = 'store';
    case PLATFORM = 'platform';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::STORE => 'Toko',
            self::PLATFORM => 'Platform',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::STORE => 'blue',
            self::PLATFORM => 'purple',
        };
    }
}
