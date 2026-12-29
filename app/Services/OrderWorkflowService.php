<?php

// Tujuan file: perpindahan status pesanan dari dibuat sampai selesai, batal, atau diretur (UC-22 s.d. UC-32).

namespace App\Services;

use App\Enums\ComplaintStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Exceptions\BusinessException;
use App\Models\Order;
use App\Models\OrderComplaint;
use App\Models\Refund;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\DB;

class OrderWorkflowService
{
    public function __construct(private InventoryService $inventory, private WalletService $wallet, private AuditLogService $audit)
    {
    }

    /** Pembeli membatalkan pesanan yang belum dikemas. */
    public function cancelByBuyer(Order $order, string $reason): void
    {
        $order = $this->cancel($order, 'buyer', $reason, [OrderStatus::MENUNGGU_PEMBAYARAN, OrderStatus::DIPROSES]);
        $order->store->owner->notify(new SystemNotification('Pesanan dibatalkan pembeli', "{$order->invoice_no}: {$reason}", "/seller/orders/{$order->id}"));
    }

    /** Penjual menolak pesanan yang sudah dibayar tetapi belum dikirim. */
    public function rejectBySeller(Order $order, string $reason): void
    {
        $order = $this->cancel($order, 'seller', $reason, [OrderStatus::DIPROSES, OrderStatus::DIKEMAS]);
        $order->buyer->notify(new SystemNotification('Pesanan ditolak penjual', "{$order->invoice_no}: {$reason}. Dana akan dikembalikan.", "/orders/{$order->id}"));
    }

    /** Batalkan karena tagihan kedaluwarsa. */
    public function cancelExpired(Order $order): void
    {
        $order = $this->cancel($order, 'system', 'Batas waktu pembayaran terlewat', [OrderStatus::MENUNGGU_PEMBAYARAN]);
        $order->buyer->notify(new SystemNotification('Pesanan kedaluwarsa', "{$order->invoice_no} dibatalkan karena belum dibayar.", "/orders/{$order->id}"));
    }

    /** Penjual mulai mengemas pesanan. */
    public function pack(Order $order): void
    {
        $order = $this->transition($order, [OrderStatus::DIPROSES], OrderStatus::DIKEMAS, 'Pesanan sedang dikemas', ['packed_at' => now()]);
        $order->buyer->notify(new SystemNotification('Pesanan dikemas', "{$order->invoice_no} sedang dikemas penjual.", "/orders/{$order->id}"));
    }

    /** Penjual mengirim pesanan dengan kurir dan nomor resi. */
    public function ship(Order $order, string $courier, string $tracking): void
    {
        $days = (int) Setting::get('auto_complete_days', config('tokokita.auto_complete_days'));
        $order = $this->transition($order, [OrderStatus::DIKEMAS], OrderStatus::DIKIRIM, "Dikirim via {$courier}, resi {$tracking}", [
            'courier_name' => $courier, 'tracking_number' => $tracking, 'shipped_at' => now(), 'auto_complete_at' => now()->addDays($days),
        ]);
        $order->buyer->notify(new SystemNotification('Pesanan dikirim', "{$order->invoice_no} dikirim via {$courier} ({$tracking}).", "/orders/{$order->id}"));
    }

    /** Pembeli mengonfirmasi pesanan diterima. */
    public function completeByBuyer(Order $order): void
    {
        $this->complete($order, [OrderStatus::DIKIRIM], 'Pesanan diterima pembeli');
    }

    /** Selesaikan otomatis pesanan yang melewati batas konfirmasi (UC-29). */
    public function autoCompleteExpired(): int
    {
        $orders = Order::where('status', OrderStatus::DIKIRIM)->where('auto_complete_at', '<=', now())->get();
        $orders->each(fn ($order) => $this->complete($order, [OrderStatus::DIKIRIM], 'Selesai otomatis oleh sistem', ['is_auto_completed' => true]));

        return $orders->count();
    }

    /** Pembeli mengajukan komplain; dana tetap ditahan. */
    public function complain(Order $order, array $data): OrderComplaint
    {
        $complaint = DB::transaction(function () use ($order, $data) {
            $locked = $this->transition($order, [OrderStatus::DIKIRIM], OrderStatus::KOMPLAIN, "Komplain: {$data['reason']}");

            return $locked->complaint()->create($data + ['user_id' => $locked->user_id, 'status' => ComplaintStatus::OPEN]);
        });

        $order->store->owner->notify(new SystemNotification('Komplain baru', "{$order->invoice_no}: {$data['reason']}", "/seller/complaints/{$complaint->id}"));
        SystemNotification::toAdmins('Komplain baru', "{$order->invoice_no}: {$data['reason']}", "/admin/complaints/{$complaint->id}");

        return $complaint;
    }

    /** Penjual menanggapi komplain; berikutnya admin yang memutuskan. */
    public function respondComplaint(OrderComplaint $complaint, string $response, ?string $evidence): void
    {
        $complaint->update(['seller_response' => $response, 'seller_evidence_path' => $evidence, 'responded_at' => now(), 'status' => ComplaintStatus::WAITING_ADMIN]);
        SystemNotification::toAdmins('Komplain ditanggapi', "{$complaint->order->invoice_no} menunggu keputusan.", "/admin/complaints/{$complaint->id}");
    }

    /** Admin memutuskan sengketa: refund ke pembeli atau teruskan dana ke penjual (UC-32). */
    public function decideComplaint(User $admin, OrderComplaint $complaint, bool $refund, string $decision): void
    {
        DB::transaction(function () use ($admin, $complaint, $refund, $decision) {
            $complaint = OrderComplaint::lockForUpdate()->findOrFail($complaint->id);

            if (! in_array($complaint->status, [ComplaintStatus::OPEN, ComplaintStatus::WAITING_ADMIN], true)) {
                throw new BusinessException('Komplain ini sudah diputuskan.');
            }

            $status = $refund ? ComplaintStatus::RESOLVED_REFUND : ComplaintStatus::RESOLVED_RELEASE;
            $complaint->update(['status' => $status, 'admin_decision' => $decision, 'resolved_by' => $admin->id, 'resolved_at' => now()]);

            if ($refund) {
                $order = $this->transition($complaint->order, [OrderStatus::KOMPLAIN], OrderStatus::DIKEMBALIKAN, "Refund disetujui admin: {$decision}");
                $this->createRefund($order, 'Retur disetujui: '.$complaint->reason);
            } else {
                $this->complete($complaint->order, [OrderStatus::KOMPLAIN], "Komplain ditutup admin: {$decision}");
            }
            $this->audit->record('complaint.'.$status->value, $complaint, [], ['decision' => $decision]);
        });

        $order = $complaint->order;
        $message = "{$order->invoice_no}: ".($refund ? 'dana dikembalikan ke pembeli.' : 'dana diteruskan ke penjual.');
        $order->buyer->notify(new SystemNotification('Keputusan komplain', $message, "/orders/{$order->id}"));
        $order->store->owner->notify(new SystemNotification('Keputusan komplain', $message, "/seller/orders/{$order->id}"));
    }

    /** Selesaikan pesanan, lepas dana escrow, dan tambah jumlah terjual. */
    private function complete(Order $order, array $from, string $note, array $extra = []): void
    {
        $order = DB::transaction(function () use ($order, $from, $note, $extra) {
            $order = $this->transition($order, $from, OrderStatus::SELESAI, $note, $extra + ['completed_at' => now()]);
            $order->items->each(fn ($item) => $item->product->increment('sold_count', $item->quantity));
            $this->wallet->releaseOrderFunds($order);

            return $order;
        });

        $order->store->owner->notify(new SystemNotification('Pesanan selesai', "{$order->invoice_no} selesai, dana masuk ke saldo tersedia.", '/seller/wallet'));
        $order->buyer->notify(new SystemNotification('Pesanan selesai', "Beri ulasan untuk {$order->invoice_no}.", "/orders/{$order->id}"));
    }

    /** Inti pembatalan: ubah status, kembalikan stok, lalu refund atau hitung ulang tagihan. */
    private function cancel(Order $order, string $by, string $reason, array $from): Order
    {
        return DB::transaction(function () use ($order, $by, $reason, $from) {
            $paid = $order->fresh()->status !== OrderStatus::MENUNGGU_PEMBAYARAN;
            $order = $this->transition($order, $from, OrderStatus::DIBATALKAN, $reason, ['cancelled_by' => $by, 'cancel_reason' => $reason]);
            $this->inventory->restoreStock($order);

            if ($paid) {
                $this->createRefund($order, $reason);
            } else {
                $this->reduceBill($order);
            }

            return $order;
        });
    }

    /** Buat antrean refund sebesar uang yang benar-benar dibayar pembeli untuk pesanan ini. */
    private function createRefund(Order $order, string $reason): Refund
    {
        $group = $order->orderGroup;
        $gross = $group->grand_total + $group->platform_discount;
        // Diskon platform dibagi proporsional ke tiap pesanan supaya refund tidak melebihi pembayaran.
        $share = $gross > 0 ? round($group->platform_discount * $order->total_amount / $gross) : 0;
        $refund = $order->refund()->create([
            'payment_id' => $group->payment->id, 'amount' => $order->total_amount - $share, 'reason' => $reason, 'status' => RefundStatus::PENDING,
        ]);
        SystemNotification::toAdmins('Refund perlu diproses', "{$order->invoice_no} sebesar ".rupiah($refund->amount).'.', "/admin/refunds/{$refund->id}");

        return $refund;
    }

    /** Kurangi tagihan gabungan ketika satu pesanan batal sebelum dibayar. */
    private function reduceBill(Order $order): void
    {
        $group = $order->orderGroup()->lockForUpdate()->first();
        $active = $group->orders()->where('status', '!=', OrderStatus::DIBATALKAN)->get();
        $gross = $group->grand_total + $group->platform_discount;
        $discount = $gross > 0 ? round($group->platform_discount * $active->sum('total_amount') / $gross) : 0;

        $order->storeVoucher?->usages()->where('order_id', $order->id)->delete();

        if ($active->isEmpty()) {
            $group->platformVoucher?->usages()->where('order_group_id', $group->id)->delete();
            $group->payment->update(['status' => PaymentStatus::EXPIRED]);

            return;
        }

        $group->update([
            'products_total' => $active->sum('products_subtotal'), 'shipping_total' => $active->sum('shipping_cost'),
            'store_discount_total' => $active->sum('store_discount'), 'platform_discount' => $discount,
            'grand_total' => $active->sum('total_amount') - $discount,
        ]);
        $group->payment->update(['amount' => $group->grand_total]);
    }

    /** Ubah status dengan kunci baris dan catat riwayatnya. */
    private function transition(Order $order, array $from, OrderStatus $to, string $note, array $extra = []): Order
    {
        return DB::transaction(function () use ($order, $from, $to, $note, $extra) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);

            if (! in_array($locked->status, $from, true)) {
                throw new BusinessException("Pesanan berstatus {$locked->status->label()}, aksi ini tidak dapat dilakukan.");
            }

            $locked->update($extra + ['status' => $to]);
            $locked->statusHistories()->create(['status' => $to, 'note' => $note, 'changed_by' => auth()->id()]);

            return $locked;
        });
    }
}
