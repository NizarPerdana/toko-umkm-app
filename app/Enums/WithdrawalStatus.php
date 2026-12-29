<?php

// Tujuan file: enum status pencairan dana.

namespace App\Enums;

enum WithdrawalStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case REJECTED = 'rejected';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu',
            self::PAID => 'Ditransfer',
            self::REJECTED => 'Ditolak',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'amber',
            self::PAID => 'green',
            self::REJECTED => 'red',
        };
    }
}
