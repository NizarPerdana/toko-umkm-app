<?php

// Tujuan file: pengajuan pembukaan toko (UC-36).

namespace App\Http\Controllers;

use App\Enums\StoreStatus;
use App\Exceptions\BusinessException;
use App\Http\Requests\StoreApplicationRequest;
use App\Models\Store;
use App\Notifications\SystemNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StoreApplicationController extends Controller
{
    /** Form pengajuan atau status pengajuan. */
    public function create(Request $request): View|RedirectResponse
    {
        return $request->user()->hasActiveStore()
            ? redirect()->route('seller.dashboard')
            : view('buyer.store-application', ['store' => $request->user()->store]);
    }

    /** Kirim atau perbaiki pengajuan yang ditolak. */
    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->store && $user->store->status !== StoreStatus::REJECTED) {
            throw new BusinessException('Anda sudah memiliki toko atau pengajuan yang sedang diproses.');
        }

        $data = $request->safe()->except('verification_doc') + [
            'slug' => Str::slug($request->validated('name')).'-'.Str::lower(Str::random(4)), 'status' => StoreStatus::PENDING, 'rejection_reason' => null,
            'verification_doc_path' => $request->file('verification_doc')->store('store-documents'),
        ];
        $store = Store::updateOrCreate(['user_id' => $user->id], $data);
        SystemNotification::toAdmins('Pengajuan toko baru', "{$store->name} menunggu verifikasi.", "/admin/stores/{$store->id}");

        return back()->with('success', 'Pengajuan toko dikirim. Admin akan memeriksanya.');
    }
}
