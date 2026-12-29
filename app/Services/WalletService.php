<?php

// Tujuan file: saldo escrow, komisi, refund, dan pencairan dana toko (UC-20, UC-53 s.d. UC-56).
//
// Buku besar wallet_transactions mencatat pergerakan SALDO TERSEDIA, sehingga selalu berlaku:
//   total kredit - total debit = available_balance.
// Peristiwa yang hanya menyentuh saldo tertahan (refund, transfer pencairan) dicatat dengan
// debit/kredit 0 dan nominalnya ditulis pada keterangan.

namespace App\Services;

use App\Enums\RefundStatus;
use App\Enums\WalletTransactionType as Type;
use App\Enums\WithdrawalStatus;
use App\Exceptions\BusinessException;
use App\Models\Order;
use App\Models\Refund;
use App\Models\Setting;
use App\Models\Store;
use App\Models\StoreBankAccount;
use App\Models\StoreWallet;
use App\Models\User;
use App\Models\Withdrawal;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    public function __construct(private AuditLogService $audit)
    {
    }

    /** Tahan dana pesanan yang baru lunas (escrow). */
    public function holdOrderFunds(Order $order): void
    {
        $this->lock($order->store_id)->increment('pending_balance', $order->seller_net_amount);
    }

    /** Pindahkan dana pesanan selesai ke saldo tersedia. Aman dipanggil berulang (idempoten). */
    public function releaseOrderFunds(Order $order): float
    {
        return DB::transaction(function () use ($order) {
            $wallet = $this->lock($order->store_id);

            if ($wallet->transactions()->where(['reference_type' => 'order', 'reference_id' => $order->id, 'type' => Type::CREDIT_SALE])->exists()) {
                return 0.0;
            }

            $net = (float) $order->seller_net_amount;
            $commission = (float) $order->commission_amount;
            $wallet->decrement('pending_balance', $net);
            $wallet->increment('available_balance', $net + $commission);
            $this->ledger($wallet, Type::CREDIT_SALE, "Hasil penjualan {$order->invoice_no}", 'order', $order->id, credit: $net + $commission);

            if ($commission > 0) {
                $wallet->decrement('available_balance', $commission);
                $this->ledger($wallet, Type::COMMISSION, "Komisi platform {$order->invoice_no}", 'order', $order->id, debit: $commission);
            }

            return $net;
        });
    }

    /** Penjual mengajukan pencairan; saldo langsung ditahan (BR-10). */
    public function requestWithdrawal(Store $store, StoreBankAccount $bankAccount, float $amount, ?string $note): Withdrawal
    {
        $withdrawal = DB::transaction(function () use ($store, $bankAccount, $amount, $note) {
            $wallet = $this->lock($store->id);
            $minimum = (float) Setting::get('min_withdrawal', config('tokokita.min_withdrawal'));

            if ($amount < $minimum) {
                throw new BusinessException('Minimal pencairan adalah '.rupiah($minimum).'.');
            }
            if ($amount > $wallet->available_balance) {
                throw new BusinessException('Saldo tersedia tidak mencukupi.');
            }

            $wallet->decrement('available_balance', $amount, ['held_withdrawal' => $wallet->held_withdrawal + $amount]);
            $withdrawal = $store->withdrawals()->create([
                'bank_account_id' => $bankAccount->id,
                'withdrawal_code' => 'WD-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'bank_name_snapshot' => $bankAccount->bank_name,
                'account_number_snapshot' => $bankAccount->account_number,
                'account_holder_snapshot' => $bankAccount->account_holder_name,
                'amount' => $amount,
                'note' => $note,
                'status' => WithdrawalStatus::PENDING,
            ]);
            $this->ledger($wallet, Type::WITHDRAWAL_HOLD, "Pengajuan {$withdrawal->withdrawal_code}", 'withdrawal', $withdrawal->id, debit: $amount);

            return $withdrawal;
        });

        SystemNotification::toAdmins('Pencairan dana baru', "{$store->name} mengajukan ".rupiah($amount).'.', "/admin/withdrawals/{$withdrawal->id}");

        return $withdrawal;
    }

    /** Admin menyetujui dan mencatat bukti transfer. */
    public function approveWithdrawal(User $admin, Withdrawal $withdrawal, string $ref, string $proofPath): void
    {
        DB::transaction(function () use ($admin, $withdrawal, $ref, $proofPath) {
            $withdrawal = $this->lockPending($withdrawal);
            $wallet = $this->lock($withdrawal->store_id);
            $wallet->decrement('held_withdrawal', $withdrawal->amount);
            $withdrawal->update([
                'status' => WithdrawalStatus::PAID, 'transfer_reference' => $ref, 'proof_path' => $proofPath,
                'processed_by' => $admin->id, 'processed_at' => now(),
            ]);
            $this->ledger($wallet, Type::WITHDRAWAL_PAID, "{$withdrawal->withdrawal_code} ditransfer ".rupiah($withdrawal->amount), 'withdrawal', $withdrawal->id);
            $this->audit->record('withdrawal.paid', $withdrawal, ['status' => 'pending'], ['status' => 'paid', 'transfer_reference' => $ref]);
        });

        $withdrawal->store->owner->notify(new SystemNotification('Dana telah ditransfer', "Pencairan {$withdrawal->withdrawal_code} selesai.", '/seller/wallet'));
    }

    /** Admin menolak; saldo yang ditahan dikembalikan ke saldo tersedia. */
    public function rejectWithdrawal(User $admin, Withdrawal $withdrawal, string $reason): void
    {
        DB::transaction(function () use ($admin, $withdrawal, $reason) {
            $withdrawal = $this->lockPending($withdrawal);
            $wallet = $this->lock($withdrawal->store_id);
            $wallet->increment('available_balance', $withdrawal->amount, ['held_withdrawal' => $wallet->held_withdrawal - $withdrawal->amount]);
            $withdrawal->update([
                'status' => WithdrawalStatus::REJECTED, 'rejection_reason' => $reason,
                'processed_by' => $admin->id, 'processed_at' => now(),
            ]);
            $this->ledger($wallet, Type::WITHDRAWAL_REJECTED, "{$withdrawal->withdrawal_code} ditolak", 'withdrawal', $withdrawal->id, credit: (float) $withdrawal->amount);
            $this->audit->record('withdrawal.rejected', $withdrawal, ['status' => 'pending'], ['status' => 'rejected', 'reason' => $reason]);
        });

        $withdrawal->store->owner->notify(new SystemNotification('Pencairan ditolak', "{$withdrawal->withdrawal_code}: {$reason}", '/seller/wallet'));
    }

    /** Kurangi saldo tertahan saat refund selesai ditransfer ke pembeli. */
    public function recordRefundDeduction(Refund $refund): void
    {
        $order = $refund->order;
        $wallet = $this->lock($order->store_id);
        $wallet->decrement('pending_balance', $order->seller_net_amount);
        $this->ledger($wallet, Type::REFUND, "Refund {$order->invoice_no}, saldo tertahan berkurang ".rupiah($order->seller_net_amount), 'refund', $refund->id);
    }

    /** Selesaikan refund: simpan bukti, sesuaikan saldo tertahan, dan catat audit. */
    public function completeRefund(User $admin, Refund $refund, float $amount, string $ref, string $proofPath): void
    {
        DB::transaction(function () use ($admin, $refund, $amount, $ref, $proofPath) {
            $refund = Refund::lockForUpdate()->findOrFail($refund->id);

            if ($refund->status !== RefundStatus::PENDING) {
                throw new BusinessException('Refund ini sudah diproses.');
            }

            $refund->update([
                'amount' => $amount, 'transfer_reference' => $ref, 'proof_path' => $proofPath,
                'status' => RefundStatus::COMPLETED, 'processed_by' => $admin->id, 'processed_at' => now(),
            ]);
            $this->recordRefundDeduction($refund);

            // Tagihan ditandai dikembalikan bila semua pesanan di dalamnya sudah direfund.
            $orders = $refund->payment->orderGroup->orders();
            if ((clone $orders)->count() === (clone $orders)->whereHas('refund', fn ($q) => $q->where('status', RefundStatus::COMPLETED))->count()) {
                $refund->payment->update(['status' => \App\Enums\PaymentStatus::REFUNDED]);
            }
            $this->audit->record('refund.completed', $refund, ['status' => 'pending'], ['status' => 'completed', 'amount' => $amount]);
        });

        $order = $refund->order;
        $order->buyer->notify(new SystemNotification('Refund ditransfer', "Dana {$order->invoice_no} sebesar ".rupiah($amount).' telah dikirim.', "/orders/{$order->id}"));
        $order->store->owner->notify(new SystemNotification('Penyesuaian saldo', "Refund {$order->invoice_no} selesai.", '/seller/wallet'));
    }

    /** Kunci dompet toko; dibuat otomatis bila belum ada. */
    private function lock(int $storeId): StoreWallet
    {
        StoreWallet::firstOrCreate(['store_id' => $storeId]);

        return StoreWallet::where('store_id', $storeId)->lockForUpdate()->first();
    }

    /** Kunci pengajuan dan pastikan belum diproses admin lain. */
    private function lockPending(Withdrawal $withdrawal): Withdrawal
    {
        $locked = Withdrawal::lockForUpdate()->findOrFail($withdrawal->id);

        return $locked->status === WithdrawalStatus::PENDING ? $locked : throw new BusinessException('Pengajuan ini sudah diproses.');
    }

    /** Tulis satu baris buku besar dengan saldo tersedia terkini. */
    private function ledger(StoreWallet $wallet, Type $type, string $description, string $refType, int $refId, float $debit = 0, float $credit = 0): void
    {
        $wallet->transactions()->create([
            'store_id' => $wallet->store_id, 'type' => $type, 'debit' => $debit, 'credit' => $credit,
            'balance_after' => $wallet->refresh()->available_balance, 'reference_type' => $refType,
            'reference_id' => $refId, 'description' => $description,
        ]);
    }
}
