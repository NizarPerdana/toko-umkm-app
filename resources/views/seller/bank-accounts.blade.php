@extends('layouts.app')
@section('title', 'Rekening bank')
@section('content')
<x-title title="Rekening bank" />
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Bank</th><th>Nomor</th><th>Pemilik</th><th>Utama</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($accounts as $account)
            <tr>
                <td>{{ $account->bank_name }}</td>
                <td>{{ $account->account_number }}</td>
                <td>{{ $account->account_holder_name }}</td>
                <td>{{ $account->is_primary ? 'Ya' : '-' }}</td>
                <td><div class="flex gap-2"><a class="btn btn-sm" href="{{ route('seller.bank-accounts.edit', $account) }}">Edit</a><x-action :url="route('seller.bank-accounts.destroy', $account)" method="DELETE" label="Hapus" class="btn-danger" confirm="Hapus rekening {{ $account->account_number }}?" /></div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada rekening.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<form method="POST" action="{{ $editing ? route('seller.bank-accounts.update', $editing) : route('seller.bank-accounts.store') }}" class="card mt-6 grid max-w-3xl gap-4 sm:grid-cols-3">
    @csrf @method($editing ? 'PUT' : 'POST')
    <h2 class="sm:col-span-3">{{ $editing ? 'Edit rekening' : 'Tambah rekening' }}</h2>
    <x-field name="bank_name" label="Nama bank" :value="$editing?->bank_name" required />
    <x-field name="account_number" label="Nomor rekening" :value="$editing?->account_number" inputmode="numeric" required />
    <x-field name="account_holder_name" label="Nama pemilik" :value="$editing?->account_holder_name" required />
    <x-check name="is_primary" label="Rekening utama" :checked="$editing?->is_primary" />
    <div class="sm:col-span-3"><button class="btn btn-primary">Simpan rekening</button></div>
</form>
@endsection
