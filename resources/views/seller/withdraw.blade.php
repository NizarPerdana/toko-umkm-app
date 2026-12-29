@extends('layouts.app')
@section('title', 'Cairkan dana')
@section('content')
<x-title title="Cairkan dana" :subtitle="'Saldo tersedia '.rupiah($wallet->available_balance)" />
<form method="POST" action="{{ route('seller.withdrawals.store') }}" class="card max-w-xl space-y-4">
    @csrf
    <x-select name="bank_account_id" label="Rekening tujuan" :options="$accounts->mapWithKeys(fn ($a) => [$a->id => $a->bank_name.' '.$a->account_number.' a.n. '.$a->account_holder_name])" />
    <x-field name="amount" label="Nominal (Rp)" type="number" min="1" :help="'Minimal '.rupiah($minimum).'.'" required />
    <x-field name="note" label="Catatan (opsional)" />
    <button class="btn btn-primary">Ajukan pencairan</button>
</form>
@endsection
