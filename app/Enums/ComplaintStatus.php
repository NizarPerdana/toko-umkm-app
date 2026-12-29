<?php

// Tujuan file: enum status komplain.

namespace App\Enums;

enum ComplaintStatus: string
{
    case OPEN = 'open';
    case WAITING_ADMIN = 'waiting_admin';
    case RESOLVED_REFUND = 'resolved_refund';
    case RESOLVED_RELEASE = 'resolved_release';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Menunggu Tanggapan Penjual',
            self::WAITING_ADMIN => 'Menunggu Keputusan Admin',
            self::RESOLVED_REFUND => 'Refund ke Pembeli',
            self::RESOLVED_RELEASE => 'Dana ke Penjual',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::OPEN => 'amber',
            self::WAITING_ADMIN => 'blue',
            self::RESOLVED_REFUND => 'green',
            self::RESOLVED_RELEASE => 'green',
        };
    }
}
