<?php

// Tujuan file: enum status pembayaran.

namespace App\Enums;

enum PaymentStatus: string
{
    case UNPAID = 'unpaid';
    case PENDING = 'pending';
    case PAID = 'paid';
    case EXPIRED = 'expired';
    case REFUNDED = 'refunded';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::UNPAID => 'Belum Dibayar',
            self::PENDING => 'Menunggu Verifikasi',
            self::PAID => 'Lunas',
            self::EXPIRED => 'Kedaluwarsa',
            self::REFUNDED => 'Dikembalikan',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::UNPAID => 'amber',
            self::PENDING => 'blue',
            self::PAID => 'green',
            self::EXPIRED => 'red',
            self::REFUNDED => 'gray',
        };
    }
}
