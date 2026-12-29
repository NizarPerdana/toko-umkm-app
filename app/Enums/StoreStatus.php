<?php

// Tujuan file: enum siklus hidup toko.

namespace App\Enums;

enum StoreStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case REJECTED = 'rejected';
    case SUSPENDED = 'suspended';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Verifikasi',
            self::ACTIVE => 'Aktif',
            self::REJECTED => 'Ditolak',
            self::SUSPENDED => 'Ditangguhkan',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'amber',
            self::ACTIVE => 'green',
            self::REJECTED => 'red',
            self::SUSPENDED => 'red',
        };
    }
}
