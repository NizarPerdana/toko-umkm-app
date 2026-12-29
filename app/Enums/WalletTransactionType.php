<?php

// Tujuan file: enum jenis mutasi saldo toko.

namespace App\Enums;

enum WalletTransactionType: string
{
    case CREDIT_SALE = 'credit_sale';
    case COMMISSION = 'commission';
    case WITHDRAWAL_HOLD = 'withdrawal_hold';
    case WITHDRAWAL_PAID = 'withdrawal_paid';
    case WITHDRAWAL_REJECTED = 'withdrawal_rejected';
    case REFUND = 'refund';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::CREDIT_SALE => 'Hasil Penjualan',
            self::COMMISSION => 'Komisi Platform',
            self::WITHDRAWAL_HOLD => 'Pencairan Diajukan',
            self::WITHDRAWAL_PAID => 'Pencairan Ditransfer',
            self::WITHDRAWAL_REJECTED => 'Pencairan Ditolak',
            self::REFUND => 'Refund',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::CREDIT_SALE => 'green',
            self::COMMISSION => 'red',
            self::WITHDRAWAL_HOLD => 'amber',
            self::WITHDRAWAL_PAID => 'blue',
            self::WITHDRAWAL_REJECTED => 'gray',
            self::REFUND => 'red',
        };
    }
}
