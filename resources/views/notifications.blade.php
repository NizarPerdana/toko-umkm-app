@extends('layouts.app')
@section('title', 'Notifikasi')
@section('content')
<x-title title="Notifikasi"><x-action :url="route('notifications.read-all')" label="Tandai semua dibaca" /></x-title>
<ul class="divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white">
    @forelse ($notifications as $notification)
        <li>
            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                @csrf
                <button class="w-full px-5 py-4 text-left hover:bg-slate-50 {{ $notification->read_at ? '' : 'bg-teal-50' }}">
                    <span class="font-semibold text-slate-800">{{ $notification->data['title'] }}</span>
                    <span class="block text-sm">{{ $notification->data['message'] }}</span>
                    <time class="text-xs text-slate-500">{{ $notification->created_at->diffForHumans() }}</time>
                </button>
            </form>
        </li>
    @empty
        <li class="muted p-8 text-center">Belum ada notifikasi.</li>
    @endforelse
</ul>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
