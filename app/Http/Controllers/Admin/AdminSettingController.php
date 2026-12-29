<?php

// Tujuan file: pengaturan global dan tarif ongkir (UC-58).

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use App\Http\Requests\ShippingRateRequest;
use App\Models\Setting;
use App\Models\ShippingRate;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    /** Halaman pengaturan. */
    public function index(): View
    {
        return view('admin.settings', ['settings' => Setting::pluck('value', 'key'), 'rates' => ShippingRate::orderBy('origin_city')->orderBy('destination_city')->orderBy('service_name')->paginate(12)]);
    }

    /** Simpan pengaturan; perubahan dicatat di audit log. */
    public function updateSettings(SettingsRequest $request, AuditLogService $audit): RedirectResponse
    {
        foreach ($request->validated() as $key => $value) {
            $old = Setting::get($key);
            if ((string) $old !== (string) $value) {
                Setting::set($key, $value);
                $audit->record('setting.updated', Setting::firstWhere('key', $key), [$key => $old], [$key => $value]);
            }
        }

        return back()->with('success', 'Pengaturan disimpan.');
    }

    /** Tambah tarif baru, atau perbarui bila rute dan layanannya sudah ada. */
    public function manageShippingRates(ShippingRateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        ShippingRate::updateOrCreate(array_intersect_key($data, array_flip(['origin_city', 'destination_city', 'service_name'])), $data + ['is_active' => true]);

        return back()->with('success', 'Tarif ongkir disimpan.');
    }

    /** Hapus tarif. */
    public function destroyShippingRate(ShippingRate $rate): RedirectResponse
    {
        $rate->delete();

        return back()->with('success', 'Tarif ongkir dihapus.');
    }
}
