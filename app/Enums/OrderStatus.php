<?php

// Tujuan file: enum siklus hidup pesanan.

namespace App\Enums;

enum OrderStatus: string
{
    case MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    case MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    case DIPROSES = 'diproses';
    case DIKEMAS = 'dikemas';
    case DIKIRIM = 'dikirim';
    case SELESAI = 'selesai';
    case DIBATALKAN = 'dibatalkan';
    case KOMPLAIN = 'komplain';
    case DIKEMBALIKAN = 'dikembalikan';

    /** Teks yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::MENUNGGU_PEMBAYARAN => 'Menunggu Pembayaran',
            self::MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::DIPROSES => 'Diproses',
            self::DIKEMAS => 'Dikemas',
            self::DIKIRIM => 'Dikirim',
            self::SELESAI => 'Selesai',
            self::DIBATALKAN => 'Dibatalkan',
            self::KOMPLAIN => 'Komplain',
            self::DIKEMBALIKAN => 'Dikembalikan',
        };
    }

    /** Warna lencana di antarmuka. */
    public function color(): string
    {
        return match ($this) {
            self::MENUNGGU_PEMBAYARAN => 'amber',
            self::MENUNGGU_VERIFIKASI => 'amber',
            self::DIPROSES => 'blue',
            self::DIKEMAS => 'blue',
            self::DIKIRIM => 'purple',
            self::SELESAI => 'green',
            self::DIBATALKAN => 'red',
            self::KOMPLAIN => 'red',
            self::DIKEMBALIKAN => 'gray',
        };
    }
}
