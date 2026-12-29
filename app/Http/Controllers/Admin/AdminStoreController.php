<?php

// Tujuan file: verifikasi dan penangguhan toko (UC-39, UC-40).

namespace App\Http\Controllers\Admin;

use App\Enums\StoreStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\DecisionRequest;
use App\Http\Requests\ReasonRequest;
use App\Models\Store;
use App\Notifications\SystemNotification;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminStoreController extends Controller
{
    public function __construct(private AuditLogService $audit)
    {
    }

    /** Daftar toko. */
    public function index(Request $request): View
    {
        $stores = Store::with('owner')->withCount('products')
            ->when(StoreStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $key) => $q->where('name', 'like', "%{$key}%"))
            ->orderByRaw("status = 'pending' desc")->latest()->paginate(15)->withQueryString();

        return view('admin.stores.index', compact('stores'));
    }

    /** Detail toko. */
    public function show(Store $store): View
    {
        return view('admin.stores.show', ['store' => $store->load(['owner', 'wallet', 'verifier'])->loadCount(['products', 'orders'])]);
    }

    /** Setujui atau tolak pengajuan. */
    public function verify(DecisionRequest $request, Store $store): RedirectResponse
    {
        abort_unless($store->status === StoreStatus::PENDING, 409, 'Pengajuan sudah diproses.');
        $approved = $request->validated('decision') === 'approve';
        $approved && $store->wallet()->firstOrCreate([]);

        $this->change($store, $approved ? 'store.approved' : 'store.rejected', [
            'status' => $approved ? StoreStatus::ACTIVE : StoreStatus::REJECTED, 'rejection_reason' => $approved ? null : $request->validated('reason'),
            'verified_by' => $request->user()->id, 'verified_at' => $approved ? now() : null,
        ], $approved ? 'Toko disetujui' : 'Pengajuan toko ditolak', $approved ? "{$store->name} sudah aktif. Mulai tambahkan produk." : (string) $request->validated('reason'), $approved ? '/seller/dashboard' : '/buka-toko');

        return back()->with('success', $approved ? 'Toko disetujui.' : 'Pengajuan ditolak.');
    }

    /** Tangguhkan toko; produknya otomatis hilang dari katalog. */
    public function suspend(ReasonRequest $request, Store $store): RedirectResponse
    {
        abort_unless($store->status === StoreStatus::ACTIVE, 409, 'Hanya toko aktif yang dapat ditangguhkan.');
        $reason = $request->validated('reason');
        $this->change($store, 'store.suspended', ['status' => StoreStatus::SUSPENDED, 'suspend_reason' => $reason, 'suspended_at' => now()], 'Toko ditangguhkan', $reason, '/buka-toko');

        return back()->with('success', 'Toko ditangguhkan.');
    }

    /** Aktifkan kembali toko. */
    public function activate(Store $store): RedirectResponse
    {
        abort_unless($store->status === StoreStatus::SUSPENDED, 409, 'Toko tidak sedang ditangguhkan.');
        $this->change($store, 'store.activated', ['status' => StoreStatus::ACTIVE, 'suspend_reason' => null, 'suspended_at' => null], 'Toko aktif kembali', "{$store->name} dapat berjualan lagi.", '/seller/dashboard');

        return back()->with('success', 'Toko diaktifkan kembali.');
    }

    /** Ubah status toko, catat audit, dan beri tahu pemiliknya. */
    private function change(Store $store, string $action, array $data, string $title, string $message, string $url): void
    {
        DB::transaction(function () use ($store, $action, $data) {
            $old = $store->status->value;
            $store->update($data);
            $this->audit->record($action, $store, ['status' => $old], ['status' => $store->status->value]);
        });
        $store->owner->notify(new SystemNotification($title, $message, $url));
    }
}
