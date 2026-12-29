@extends('layouts.app')
@section('title', 'Pengaturan')
@section('content')
<x-title title="Pengaturan" />
<form method="POST" action="{{ route('admin.settings.update') }}" class="card mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @csrf @method('PUT')
    @foreach (['commission_rate' => ['Komisi platform (%)', 'number'], 'payment_expiry_hours' => ['Batas bayar (jam)', 'number'], 'auto_complete_days' => ['Selesai otomatis (hari)', 'number'], 'min_withdrawal' => ['Minimal pencairan (Rp)', 'number'], 'fallback_shipping_rate' => ['Ongkir cadangan per kg (Rp)', 'number'], 'support_contact' => ['Kontak bantuan', 'text'], 'bank_name' => ['Bank tujuan', 'text'], 'bank_account_number' => ['Nomor rekening', 'text'], 'bank_account_holder' => ['Pemilik rekening', 'text']] as $key => [$label, $type])
        <x-field :name="$key" :label="$label" :type="$type" step="any" :value="$settings[$key] ?? config('tokokita.'.$key)" required />
    @endforeach
    <div class="sm:col-span-2 lg:col-span-3"><button class="btn btn-primary">Simpan pengaturan</button></div>
</form>
<h2 class="mb-3">Tarif ongkir lokal</h2>
<form method="POST" action="{{ route('admin.shipping-rates.store') }}" class="card mb-4 grid gap-4 sm:grid-cols-3 lg:grid-cols-6">
    @csrf
    <x-field name="origin_city" label="Kota asal" required /><x-field name="destination_city" label="Kota tujuan" required /><x-field name="service_name" label="Layanan" required /><x-field name="rate_per_kg" label="Tarif per kg" type="number" min="0" required /><x-field name="etd_days" label="Estimasi (hari)" required />
    <div class="self-end"><button class="btn btn-primary">Simpan tarif</button></div>
</form>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Asal</th><th>Tujuan</th><th>Layanan</th><th class="num">Tarif per kg</th><th>Estimasi</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($rates as $rate)
            <tr>
                <td>{{ $rate->origin_city }}</td>
                <td>{{ $rate->destination_city }}</td>
                <td>{{ $rate->service_name }}</td>
                <td class="num">{{ rupiah($rate->rate_per_kg) }}</td>
                <td>{{ $rate->etd_days }} hari</td>
                <td><x-action :url="route('admin.shipping-rates.destroy', $rate)" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus tarif ini?" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada tarif.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $rates->links() }}</div>
@endsection
