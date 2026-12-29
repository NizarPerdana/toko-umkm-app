<?php

// Tujuan file: enum status produk.

namespace App\Enums;

enum ProductStatus: string
{
    case DRAFT = 'draft';
    case ACTIVE = 'active';
    case ARCHIVED = 'archived';
    case TAKEDOWN = 'takedown';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draf',
            self::ACTIVE => 'Aktif',
            self::ARCHIVED => 'Diarsipkan',
            self::TAKEDOWN => 'Diturunkan Admin',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'gray',
            self::ACTIVE => 'green',
            self::ARCHIVED => 'gray',
            self::TAKEDOWN => 'red',
        };
    }
}
