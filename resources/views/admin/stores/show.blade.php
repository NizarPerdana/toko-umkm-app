@extends('layouts.app')
@section('title', $store->name)
@section('content')
<x-title :title="$store->name"><x-badge :status="$store->status" class="self-center" /></x-title>
<div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
    <dl class="card grid gap-4 text-sm sm:grid-cols-2">
        @foreach (['Pemilik' => $store->owner->name.' ('.$store->owner->email.')', 'Bidang usaha' => $store->business_category, 'Telepon' => $store->phone, 'Alamat' => "{$store->address}, {$store->city}, {$store->province}", 'Produk' => $store->products_count, 'Pesanan' => $store->orders_count, 'Saldo tersedia' => rupiah($store->wallet?->available_balance), 'Diverifikasi oleh' => $store->verifier?->name ?? '-', 'Deskripsi' => $store->description ?? '-', 'Catatan' => $store->suspend_reason ?? $store->rejection_reason ?? '-'] as $label => $value)
            <div><dt class="text-slate-500">{{ $label }}</dt><dd class="font-medium text-slate-900">{{ $value }}</dd></div>
        @endforeach
        @if ($store->verification_doc_path)<div><dt class="text-slate-500">Dokumen usaha</dt><dd><a class="link" target="_blank" href="{{ route('files.show', ['store', $store->id]) }}">Buka dokumen</a></dd></div>@endif
    </dl>
    <section class="card h-fit"><h2 class="mb-3">Tindakan</h2>
        @switch ($store->status)
            @case (App\Enums\StoreStatus::PENDING) <form method="POST" action="{{ route('admin.stores.verify', $store) }}" class="space-y-3">@csrf<x-textarea name="reason" label="Alasan (wajib bila menolak)" rows="2" /><div class="flex gap-2"><button name="decision" value="approve" class="btn btn-primary">Setujui toko</button><button name="decision" value="reject" class="btn btn-danger">Tolak</button></div></form> @break
            @case (App\Enums\StoreStatus::ACTIVE) <form method="POST" action="{{ route('admin.stores.suspend', $store) }}" class="space-y-3">@csrf<x-textarea name="reason" label="Alasan penangguhan" rows="2" required /><button class="btn btn-danger">Tangguhkan toko</button></form> @break
            @case (App\Enums\StoreStatus::SUSPENDED) <x-action :url="route('admin.stores.activate', $store)" label="Aktifkan kembali" class="btn-primary" /> @break
            @default <p class="muted">Menunggu penjual memperbaiki pengajuan.</p>
        @endswitch
    </section>
</div>
@endsection
