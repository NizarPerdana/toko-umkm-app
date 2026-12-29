<?php

// Tujuan file: seluruh perubahan stok, selalu atomik dan tercatat di stock_movements (UC-45 s.d. UC-49).

namespace App\Services;

use App\Enums\StockMovementType;
use App\Exceptions\BusinessException;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /** Kurangi stok semua item pesanan. Melempar galat (dan membatalkan transaksi) bila stok kurang. */
    public function decrementStock(Order $order): bool
    {
        foreach ($order->items->sortBy(['product_id', 'variant_id']) as $item) {
            $this->change($this->lock($item->product_id, $item->variant_id), -$item->quantity, StockMovementType::SALE, "Penjualan {$order->invoice_no}", $order);
        }

        return true;
    }

    /** Kembalikan stok pesanan yang dibatalkan, ditolak, kedaluwarsa, atau diretur (UC-46). */
    public function restoreStock(Order $order): bool
    {
        foreach ($order->items->sortBy(['product_id', 'variant_id']) as $item) {
            $this->change($this->lock($item->product_id, $item->variant_id), $item->quantity, StockMovementType::CANCEL_RETURN, "Pengembalian {$order->invoice_no}", $order);
        }

        return true;
    }

    /** Penyesuaian manual: stok masuk, rusak/hilang, atau opname (qty opname = jumlah fisik). */
    public function adjustManual(User $user, Product|ProductVariant $item, StockMovementType $type, int $qty, ?string $reason): void
    {
        DB::transaction(function () use ($item, $type, $qty, $reason) {
            $locked = $item instanceof ProductVariant ? $this->lock($item->product_id, $item->id) : $this->lock($item->id, null);

            $change = match ($type) {
                StockMovementType::IN => $qty,
                StockMovementType::OUT => -$qty,
                StockMovementType::OPNAME => $qty - $locked->stock,
                default => throw new BusinessException('Jenis mutasi ini tidak dapat dibuat manual.'),
            };

            $this->change($locked, $change, $type, $reason);
        });
    }

    /** Simpan satu baris buku besar stok. */
    public function recordMovement(array $data): StockMovement
    {
        return StockMovement::create($data + ['created_by' => auth()->id()]);
    }

    /** Ambil baris stok sambil menguncinya sampai transaksi selesai. */
    private function lock(int $productId, ?int $variantId): Product|ProductVariant
    {
        return $variantId
            ? ProductVariant::withTrashed()->lockForUpdate()->findOrFail($variantId)
            : Product::withTrashed()->lockForUpdate()->findOrFail($productId);
    }

    /** Terapkan perubahan stok, catat mutasinya, dan peringatkan penjual bila stok menipis. */
    private function change(Product|ProductVariant $item, int $change, StockMovementType $type, ?string $reason, ?Order $order = null): void
    {
        $before = $item->stock;
        $after = $before + $change;
        $product = $item instanceof ProductVariant ? $item->product : $item;
        $name = $item instanceof ProductVariant ? "{$product->name} ({$item->name})" : $product->name;

        if ($after < 0) {
            throw new BusinessException("Stok {$name} tidak mencukupi. Tersisa {$before}.");
        }

        $item->update(['stock' => $after]);

        if ($item instanceof ProductVariant) {
            $product->syncFromVariants();
        }

        $this->recordMovement([
            'store_id' => $product->store_id,
            'product_id' => $product->id,
            'variant_id' => $item instanceof ProductVariant ? $item->id : null,
            'type' => $type,
            'qty_change' => $change,
            'stock_before' => $before,
            'stock_after' => $after,
            'reference_type' => $order ? 'order' : null,
            'reference_id' => $order?->id,
            'reason' => $reason,
        ]);

        // Hanya beri tahu saat stok baru saja melewati batas, supaya penjual tidak dibanjiri notifikasi.
        if ($after <= $item->low_stock_threshold && $before > $item->low_stock_threshold) {
            $product->store->owner->notify(new SystemNotification('Stok menipis', "Stok {$name} tersisa {$after}.", '/seller/reports/inventory?stock_status=menipis'));
        }
    }
}
