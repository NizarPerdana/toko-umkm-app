@extends('layouts.app')
@section('title', 'Audit log')
@section('content')
<x-title title="Audit log" />
<x-filter>
    <x-select name="action" label="Aksi" :options="$actions->combine($actions)" :value="request('action')" placeholder="Semua" />
    <x-field name="from" label="Dari" type="date" :value="request('from')" />
    <x-field name="to" label="Sampai" type="date" :value="request('to')" />
</x-filter>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Waktu</th><th>Pelaku</th><th>Aksi</th><th>Entitas</th><th>Perubahan</th><th>IP</th></tr></thead>
        <tbody>
        @forelse ($logs as $log)
            <tr>
                <td>{{ $log->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                <td>{{ $log->action }}</td>
                <td>{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                <td><code class="text-xs">{{ json_encode($log->old_values) }} → {{ json_encode($log->new_values, JSON_UNESCAPED_UNICODE) }}</code></td>
                <td>{{ $log->ip_address }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada catatan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
