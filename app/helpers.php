<?php

// Tujuan file: fungsi bantu kecil yang dipakai di tampilan, PDF, dan service.

if (! function_exists('rupiah')) {
    /** Format angka menjadi Rupiah, mis. Rp 12.500. */
    function rupiah(float|int|string|null $value): string
    {
        $value = round((float) $value);

        return ($value < 0 ? '-' : '').'Rp '.number_format(abs($value), 0, ',', '.');
    }
}

if (! function_exists('media_url')) {
    /** Alamat gambar publik: aset bawaan (images/...) atau berkas unggahan (storage). */
    function media_url(?string $path): string
    {
        return match (true) {
            blank($path) => asset('images/placeholder.svg'),
            str_starts_with($path, 'images/') => asset($path),
            default => asset('storage/'.$path),
        };
    }
}
