@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<x-title title="Pengguna" />
<x-filter>
    <x-field name="q" label="Nama atau email" :value="request('q')" />
    <x-select name="status" label="Status" :options="collect(App\Enums\UserStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :value="request('status')" placeholder="Semua" />
    <x-select name="role" label="Peran" :options="['customer' => 'Pelanggan', 'seller' => 'Penjual', 'admin' => 'Admin']" :value="request('role')" placeholder="Semua" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th class="num">Pesanan</th><th>Terdaftar</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($users as $user)
            <tr>
                <td><a class="link" href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a></td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->isAdmin() ? 'Admin' : ($user->store ? 'Penjual ('.$user->store->name.')' : 'Pembeli') }}</td>
                <td class="num">{{ $user->orders_count }}</td>
                <td>{{ $user->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td><x-badge :status="$user->status" /></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Tidak ada pengguna.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
