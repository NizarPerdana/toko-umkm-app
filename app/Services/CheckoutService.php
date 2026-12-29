<?php

// Tujuan file: checkout atomik dengan pemecahan pesanan per toko (UC-12, UC-15).

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\StoreStatus;
use App\Enums\VoucherScope;
use App\Exceptions\BusinessException;
use App\Models\OrderGroup;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserAddress;
use App\Notifications\SystemNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(
        private CartService $cart,
        private ShippingService $shipping,
        private VoucherService $vouchers,
        private InventoryService $inventory,
    ) {
    }

    /** Ringkasan item terpilih per toko beserta pilihan ongkir untuk satu alamat. */
    public function prepareSummary(User $user, ?UserAddress $address = null): array
    {
        $address ??= $user->addresses()->orderByDesc('is_default')->first();
        $stores = $this->cart->selectedItems($user)->groupBy('store_id')->map(fn (Collection $items) => [
            'store' => $items->first()->store,
            'items' => $items,
            'subtotal' => $items->sum('subtotal'),
            'weight' => $this->weight($items),
            'shipping' => $address ? $this->shipping->options($items->first()->store->city, $address->city, $this->weight($items)) : collect(),
        ]);

        return ['address' => $address, 'stores' => $stores, 'subtotal' => $stores->sum('subtotal')];
    }

    /**
     * Proses checkout. Semua harga, ongkir, dan diskon dihitung ulang di server (BR-04).
     *
     * @param  array{address_id:int, shipping:array, store_vouchers?:array, platform_voucher?:?string, notes?:array}  $validated
     */
    public function process(User $user, array $validated): OrderGroup
    {
        $group = DB::transaction(function () use ($user, $validated) {
            $address = $user->addresses()->findOrFail($validated['address_id']);
            $items = $this->cart->selectedItems($user);

            if ($items->isEmpty()) {
                throw new BusinessException('Belum ada produk yang dipilih di keranjang.');
            }
            $items->each(fn ($item) => $this->ensurePurchasable($item));

            $rate = (float) Setting::get('commission_rate', config('tokokita.commission_rate'));
            $drafts = $items->groupBy('store_id')->map(function (Collection $storeItems, int $storeId) use ($user, $validated, $address, $rate) {
                $store = $storeItems->first()->store;
                $subtotal = $storeItems->sum('subtotal');
                $weight = $this->weight($storeItems);
                $shipping = $this->shipping->calculate($store->city, $address->city, $weight, $validated['shipping'][$storeId] ?? null);
                $code = $validated['store_vouchers'][$storeId] ?? null;
                $voucher = $code ? $this->vouchers->validateAndCalculate($user, $code, VoucherScope::STORE, $storeId, $subtotal, lock: true) : null;
                $discount = $voucher['discount'] ?? 0;
                // BR-08: komisi dihitung dari subtotal setelah diskon toko, tanpa ongkir.
                $commission = round(($subtotal - $discount) * $rate / 100);
                $total = $subtotal - $discount + $shipping['cost'];

                return ['items' => $storeItems, 'voucher' => $voucher, 'order' => [
                    'store_id' => $storeId,
                    'user_id' => $user->id,
                    'store_name_snapshot' => $store->name,
                    'recipient_name' => $address->recipient_name,
                    'recipient_phone' => $address->recipient_phone,
                    'shipping_address_snapshot' => $address->one_line,
                    'destination_city' => $address->city,
                    'shipping_service' => $shipping['service'],
                    'total_weight_gram' => $weight,
                    'shipping_cost' => $shipping['cost'],
                    'store_voucher_id' => $voucher['voucher']->id ?? null,
                    'products_subtotal' => $subtotal,
                    'store_discount' => $discount,
                    'commission_rate' => $rate,
                    'commission_amount' => $commission,
                    'total_amount' => $total,
                    'seller_net_amount' => $total - $commission,
                    'buyer_note' => $validated['notes'][$storeId] ?? null,
                    'status' => OrderStatus::MENUNGGU_PEMBAYARAN,
                ]];
            });

            $productsAfterDiscount = $drafts->sum('order.products_subtotal') - $drafts->sum('order.store_discount');
            $platform = filled($validated['platform_voucher'] ?? null)
                ? $this->vouchers->validateAndCalculate($user, $validated['platform_voucher'], VoucherScope::PLATFORM, null, $productsAfterDiscount, lock: true)
                : null;

            $group = $this->saveOrderGroupSnapshot($user, $drafts, $platform);
            $items->each->delete();

            return $group;
        });

        $user->notify(new SystemNotification('Pesanan dibuat', "Selesaikan pembayaran {$group->group_code} sebesar ".rupiah($group->grand_total).'.', "/pembayaran/{$group->group_code}"));
        $group->orders->each(fn ($order) => $order->store->owner->notify(
            new SystemNotification('Pesanan baru', "{$order->invoice_no} menunggu pembayaran pembeli.", "/seller/orders/{$order->id}")
        ));

        return $group;
    }

    /** Simpan grup pesanan, pesanan per toko, item, pemakaian voucher, stok, dan tagihan. */
    private function saveOrderGroupSnapshot(User $user, Collection $drafts, ?array $platform): OrderGroup
    {
        $sum = fn (string $key) => $drafts->sum("order.{$key}");
        $group = $user->orderGroups()->create([
            'group_code' => 'TKG-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
            'platform_voucher_id' => $platform['voucher']->id ?? null,
            'products_total' => $sum('products_subtotal'),
            'shipping_total' => $sum('shipping_cost'),
            'store_discount_total' => $sum('store_discount'),
            'platform_discount' => $platform['discount'] ?? 0,
            'grand_total' => $sum('total_amount') - ($platform['discount'] ?? 0),
        ]);

        foreach ($drafts as $draft) {
            $order = $group->orders()->create($draft['order'] + ['invoice_no' => 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(6))]);

            foreach ($draft['items'] as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'product_name_snapshot' => $item->product->name,
                    'variant_name_snapshot' => $item->variant?->name,
                    'sku_snapshot' => $item->variant?->sku,
                    'unit_price' => $item->unit_price,
                    'unit_cost_price' => $item->variant?->cost_price ?? $item->product->cost_price,
                    'weight_gram' => $item->variant?->weight_gram ?? $item->product->weight_gram,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                ]);
            }

            $order->statusHistories()->create(['status' => $order->status, 'note' => 'Pesanan dibuat', 'changed_by' => $user->id]);
            $this->inventory->decrementStock($order);
            $this->recordVoucherUsage($draft['voucher'], $user, $group, $order->id);
        }

        $this->recordVoucherUsage($platform, $user, $group, null);
        $group->payment()->create([
            'amount' => $group->grand_total,
            'status' => PaymentStatus::UNPAID,
            'expired_at' => now()->addHours((int) Setting::get('payment_expiry_hours', config('tokokita.payment_expiry_hours'))),
        ]);

        return $group;
    }

    /** Catat pemakaian voucher bila ada. */
    private function recordVoucherUsage(?array $voucher, User $user, OrderGroup $group, ?int $orderId): void
    {
        $voucher && $voucher['voucher']->usages()->create([
            'user_id' => $user->id,
            'order_group_id' => $group->id,
            'order_id' => $orderId,
            'discount_amount' => $voucher['discount'],
            'used_at' => now(),
        ]);
    }

    /** Pastikan toko, produk, dan varian masih dapat dibeli. */
    private function ensurePurchasable($item): void
    {
        $available = $item->store->status === StoreStatus::ACTIVE && $item->store->is_open && ! $item->store->trashed()
            && $item->product->status === ProductStatus::ACTIVE && ! $item->product->trashed()
            && $item->product->has_variants === (bool) $item->variant_id
            && (! $item->variant || ($item->variant->is_active && ! $item->variant->trashed()));

        if (! $available) {
            throw new BusinessException("{$item->product->name} sedang tidak dapat dibeli. Hapus dari keranjang untuk melanjutkan.");
        }
    }

    /** Total berat satu toko dalam gram. */
    private function weight(Collection $items): int
    {
        return (int) $items->sum(fn ($item) => ($item->variant?->weight_gram ?? $item->product->weight_gram) * $item->quantity);
    }
}
