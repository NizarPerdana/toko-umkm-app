<?php

// Tujuan file: enum peran akun.

namespace App\Enums;

enum UserRole: string
{
    case CUSTOMER = 'customer';
    case ADMIN = 'admin';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::CUSTOMER => 'Pembeli',
            self::ADMIN => 'Admin',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::CUSTOMER => 'blue',
            self::ADMIN => 'purple',
        };
    }
}
