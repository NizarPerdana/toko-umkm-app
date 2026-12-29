<?php

// Tujuan file: bukti transfer, verifikasi admin, dan tagihan kedaluwarsa (UC-17 s.d. UC-19).

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\BusinessException;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(private WalletService $wallet, private OrderWorkflowService $workflow, private AuditLogService $audit)
    {
    }

    /** Pembeli mengunggah bukti transfer. */
    public function submitProof(Payment $payment, array $data): void
    {
        DB::transaction(function () use ($payment, $data) {
            $payment = $this->lock($payment, PaymentStatus::UNPAID, 'Tagihan ini tidak sedang menunggu pembayaran.');

            if ($payment->isExpired()) {
                throw new BusinessException('Batas waktu pembayaran sudah lewat.');
            }

            $payment->update($data + ['status' => PaymentStatus::PENDING, 'rejection_reason' => null]);
            $this->moveOrders($payment, OrderStatus::MENUNGGU_PEMBAYARAN, OrderStatus::MENUNGGU_VERIFIKASI, 'Bukti pembayaran diunggah');
        });

        SystemNotification::toAdmins('Pembayaran perlu diverifikasi', "Tagihan {$payment->orderGroup->group_code} sebesar ".rupiah($payment->amount).'.', "/admin/payments/{$payment->id}");
    }

    /** Admin menerima atau menolak bukti pembayaran. */
    public function verify(User $admin, Payment $payment, string $decision, ?string $reason): void
    {
        $approved = $decision === 'approve';

        DB::transaction(function () use ($admin, $payment, $approved, $reason) {
            $payment = $this->lock($payment, PaymentStatus::PENDING, 'Pembayaran ini sudah diproses.');

            if ($approved) {
                $payment->update(['status' => PaymentStatus::PAID, 'verified_by' => $admin->id, 'verified_at' => now()]);
                $this->moveOrders($payment, OrderStatus::MENUNGGU_VERIFIKASI, OrderStatus::DIPROSES, 'Pembayaran diterima');
                $payment->orderGroup->orders()->where('status', OrderStatus::DIPROSES)->get()->each(fn ($order) => $this->wallet->holdOrderFunds($order));
            } else {
                // Beri waktu tambahan supaya pembeli sempat mengunggah ulang bukti.
                $payment->update(['status' => PaymentStatus::UNPAID, 'rejection_reason' => $reason, 'verified_by' => $admin->id, 'expired_at' => max($payment->expired_at, now()->addHours(12))]);
                $this->moveOrders($payment, OrderStatus::MENUNGGU_VERIFIKASI, OrderStatus::MENUNGGU_PEMBAYARAN, "Bukti ditolak: {$reason}");
            }
            $this->audit->record($approved ? 'payment.approved' : 'payment.rejected', $payment, ['status' => 'pending'], ['status' => $payment->status->value, 'reason' => $reason]);
        });

        $group = $payment->orderGroup;
        $group->buyer->notify($approved
            ? new SystemNotification('Pembayaran diterima', "{$group->group_code} lunas dan segera diproses.", '/orders')
            : new SystemNotification('Bukti pembayaran ditolak', "{$reason}. Silakan unggah ulang.", "/pembayaran/{$group->group_code}"));

        if ($approved) {
            $group->orders()->where('status', OrderStatus::DIPROSES)->get()->each(fn ($order) => $order->store->owner->notify(
                new SystemNotification('Pesanan siap diproses', "{$order->invoice_no} sudah dibayar.", "/seller/orders/{$order->id}")
            ));
        }
    }

    /** Batalkan semua tagihan yang lewat batas waktu; mengembalikan jumlahnya. */
    public function expireUnpaid(): int
    {
        $payments = Payment::where('status', PaymentStatus::UNPAID)->where('expired_at', '<', now())->get();

        foreach ($payments as $payment) {
            DB::transaction(function () use ($payment) {
                $payment->orderGroup->orders()->where('status', OrderStatus::MENUNGGU_PEMBAYARAN)->get()
                    ->each(fn ($order) => $this->workflow->cancelExpired($order));
                // Setelah pesanan terakhir batal, nominal asli tagihan tetap tersimpan sebagai riwayat.
                $payment->refresh()->update(['status' => PaymentStatus::EXPIRED]);
            });
        }

        return $payments->count();
    }

    /** Kunci tagihan dan pastikan statusnya sesuai. */
    private function lock(Payment $payment, PaymentStatus $expected, string $message): Payment
    {
        $locked = Payment::lockForUpdate()->findOrFail($payment->id);

        return $locked->status === $expected ? $locked : throw new BusinessException($message);
    }

    /** Pindahkan status semua pesanan dalam satu tagihan. */
    private function moveOrders(Payment $payment, OrderStatus $from, OrderStatus $to, string $note): void
    {
        foreach ($payment->orderGroup->orders()->where('status', $from)->get() as $order) {
            $order->update(['status' => $to]);
            $order->statusHistories()->create(['status' => $to, 'note' => $note, 'changed_by' => auth()->id()]);
        }
    }
}
