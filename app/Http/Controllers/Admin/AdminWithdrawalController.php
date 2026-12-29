<?php

// Tujuan file: verifikasi pencairan dana (UC-56).

namespace App\Http\Controllers\Admin;

use App\Enums\WithdrawalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReasonRequest;
use App\Http\Requests\TransferProofRequest;
use App\Models\Withdrawal;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminWithdrawalController extends Controller
{
    public function __construct(private WalletService $wallet)
    {
    }

    /** Daftar pengajuan. */
    public function index(Request $request): View
    {
        return view('admin.withdrawals.index', ['withdrawals' => Withdrawal::with('store')->when(WithdrawalStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))->orderByRaw("status = 'pending' desc")->latest()->paginate(15)->withQueryString()]);
    }

    /** Detail pengajuan. */
    public function show(Withdrawal $withdrawal): View
    {
        return view('admin.withdrawals.show', ['withdrawal' => $withdrawal->load(['store.wallet', 'store.owner', 'processor'])]);
    }

    /** Setujui dan unggah bukti transfer. */
    public function approve(TransferProofRequest $request, Withdrawal $withdrawal): RedirectResponse
    {
        $this->wallet->approveWithdrawal($request->user(), $withdrawal, $request->validated('transfer_reference'), $request->file('proof')->store('withdrawal-proofs'));

        return redirect()->route('admin.withdrawals.index')->with('success', 'Pencairan selesai.');
    }

    /** Tolak dan kembalikan saldo. */
    public function reject(ReasonRequest $request, Withdrawal $withdrawal): RedirectResponse
    {
        $this->wallet->rejectWithdrawal($request->user(), $withdrawal, $request->validated('reason'));

        return redirect()->route('admin.withdrawals.index')->with('success', 'Pengajuan ditolak.');
    }
}
