<?php

// Tujuan file: memeriksa syarat voucher dan menghitung potongannya (UC-14).

namespace App\Services;

use App\Enums\VoucherScope;
use App\Enums\VoucherType;
use App\Exceptions\BusinessException;
use App\Models\User;
use App\Models\Voucher;

class VoucherService
{
    /**
     * Validasi kode voucher lalu hitung nominal diskon.
     *
     * @return array{voucher: Voucher, discount: float}
     *
     * @throws BusinessException
     */
    public function validateAndCalculate(User $user, string $code, VoucherScope $scope, ?int $storeId, float $subtotal, bool $lock = false): array
    {
        // Baris voucher dikunci saat checkout agar kuota tidak terlampaui oleh pembeli yang bersamaan.
        $voucher = Voucher::where('code', strtoupper(trim($code)))->when($lock, fn ($q) => $q->lockForUpdate())->first();

        $error = match (true) {
            ! $voucher || ! $voucher->is_active => 'Kode voucher tidak valid.',
            ! $voucher->isCurrentlyValid() => 'Voucher belum aktif atau sudah kedaluwarsa.',
            $voucher->scope !== $scope || ($scope === VoucherScope::STORE && $voucher->store_id !== $storeId) => 'Voucher tidak berlaku untuk toko ini.',
            $subtotal < $voucher->min_purchase => 'Belanja belum mencapai minimal '.rupiah($voucher->min_purchase).'.',
            $voucher->usage_limit !== null && $voucher->usages()->count() >= $voucher->usage_limit,
            $voucher->usages()->where('user_id', $user->id)->count() >= $voucher->usage_limit_per_user => 'Kuota voucher sudah habis.',
            default => null,
        };

        if ($error) {
            throw new BusinessException($error);
        }

        return ['voucher' => $voucher, 'discount' => $this->discount($voucher, $subtotal)];
    }

    /** Nominal potongan; tidak pernah melebihi batas maksimal maupun subtotal. */
    private function discount(Voucher $voucher, float $subtotal): float
    {
        $discount = $voucher->type === VoucherType::PERCENTAGE
            ? min($subtotal * $voucher->value / 100, $voucher->max_discount ?? INF)
            : (float) $voucher->value;

        return round(min($discount, $subtotal));
    }
}
