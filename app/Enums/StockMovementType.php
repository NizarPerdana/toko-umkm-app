<?php

// Tujuan file: enum jenis mutasi stok.

namespace App\Enums;

enum StockMovementType: string
{
    case IN = 'in';
    case OUT = 'out';
    case SALE = 'sale';
    case CANCEL_RETURN = 'cancel_return';
    case OPNAME = 'opname';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::IN => 'Stok Masuk',
            self::OUT => 'Rusak/Hilang',
            self::SALE => 'Penjualan',
            self::CANCEL_RETURN => 'Pengembalian',
            self::OPNAME => 'Stock Opname',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::IN => 'green',
            self::OUT => 'red',
            self::SALE => 'blue',
            self::CANCEL_RETURN => 'amber',
            self::OPNAME => 'purple',
        };
    }
}
