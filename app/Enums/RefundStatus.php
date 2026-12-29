<?php

// Tujuan file: enum status pengembalian dana.

namespace App\Enums;

enum RefundStatus: string
{
    case PENDING = 'pending';
    case COMPLETED = 'completed';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Transfer',
            self::COMPLETED => 'Selesai',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'amber',
            self::COMPLETED => 'green',
        };
    }
}
