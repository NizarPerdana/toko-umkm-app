@extends('layouts.app')
@section('title', $user->name)
@section('content')
<x-title :title="$user->name"><x-badge :status="$user->status" class="self-center" /></x-title>
<div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
    <div class="space-y-6">
        <dl class="card grid gap-4 text-sm sm:grid-cols-2">@foreach (['Email' => $user->email, 'Telepon' => $user->phone ?? '-', 'Toko' => $user->store?->name ?? '-', 'Jumlah pesanan' => $user->orders_count, 'Jumlah ulasan' => $user->reviews_count, 'Alasan ditangguhkan' => $user->suspend_reason ?? '-'] as $label => $value)<div><dt class="text-slate-500">{{ $label }}</dt><dd class="font-medium text-slate-900">{{ $value }}</dd></div>@endforeach</dl>
        <section><h2 class="mb-3">Pesanan terakhir</h2><div class="table-wrap">
    <table class="table">
        <thead><tr><th>Invoice</th><th>Toko</th><th class="num">Total</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->invoice_no }}</td>
                <td>{{ $order->store_name_snapshot }}</td>
                <td class="num">{{ rupiah($order->total_amount) }}</td>
                <td><x-badge :status="$order->status" /></td>
            </tr>
        @empty
            <tr><td colspan="4" class="py-10 text-center text-slate-500">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></section>
    </div>
    @unless ($user->isAdmin())<section class="card h-fit"><h2 class="mb-3">Tindakan</h2>@if ($user->status === App\Enums\UserStatus::ACTIVE)<form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="space-y-3">@csrf<x-textarea name="reason" label="Alasan penangguhan" rows="2" required /><button class="btn btn-danger">Tangguhkan akun</button></form>@else<x-action :url="route('admin.users.activate', $user)" label="Aktifkan akun" class="btn-primary" />@endif</section>@endunless
</div>
@endsection
