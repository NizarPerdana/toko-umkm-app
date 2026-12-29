<?php

// Tujuan file: rekening bank toko (UC-38).

namespace App\Http\Controllers\Seller;

use App\Enums\WithdrawalStatus;
use App\Exceptions\BusinessException;
use App\Http\Controllers\Controller;
use App\Http\Requests\BankAccountRequest;
use App\Models\StoreBankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SellerBankAccountController extends Controller
{
    /** Daftar rekening. */
    public function index(Request $request): View
    {
        return view('seller.bank-accounts', ['accounts' => $request->user()->store->bankAccounts()->orderByDesc('is_primary')->get(), 'editing' => null]);
    }

    /** Tambah rekening; rekening pertama otomatis utama. */
    public function store(BankAccountRequest $request): RedirectResponse
    {
        $store = $request->user()->store;
        $this->save($store->bankAccounts()->make(), $request, ! $store->bankAccounts()->exists());

        return back()->with('success', 'Rekening ditambahkan.');
    }

    /** Form ubah pada halaman yang sama. */
    public function edit(Request $request, StoreBankAccount $account): View
    {
        $this->authorize('update', $account);

        return view('seller.bank-accounts', ['accounts' => $request->user()->store->bankAccounts()->orderByDesc('is_primary')->get(), 'editing' => $account]);
    }

    /** Simpan perubahan. */
    public function update(BankAccountRequest $request, StoreBankAccount $account): RedirectResponse
    {
        $this->authorize('update', $account);
        $this->save($account, $request, $account->is_primary);

        return redirect()->route('seller.bank-accounts.index')->with('success', 'Rekening diperbarui.');
    }

    /** Hapus rekening kecuali masih dipakai pengajuan yang menunggu. */
    public function destroy(StoreBankAccount $account): RedirectResponse
    {
        $this->authorize('delete', $account);

        if ($account->withdrawals()->where('status', WithdrawalStatus::PENDING)->exists()) {
            throw new BusinessException('Rekening masih dipakai pengajuan pencairan yang menunggu.');
        }
        $account->delete();
        $account->is_primary && $account->store->bankAccounts()->first()?->update(['is_primary' => true]);

        return back()->with('success', 'Rekening dihapus.');
    }

    /** Simpan dan pastikan hanya satu rekening utama. */
    private function save(StoreBankAccount $account, BankAccountRequest $request, bool $forcePrimary): void
    {
        DB::transaction(function () use ($account, $request, $forcePrimary) {
            $primary = $forcePrimary || $request->boolean('is_primary');
            $primary && $request->user()->store->bankAccounts()->update(['is_primary' => false]);
            $account->fill(['is_primary' => $primary] + $request->validated())->save();
        });
    }
}
