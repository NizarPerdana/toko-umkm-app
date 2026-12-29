<?php

// Tujuan file: notifikasi dalam aplikasi (UC-57).

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /** Daftar notifikasi. */
    public function index(Request $request): View
    {
        return view('notifications', ['notifications' => $request->user()->notifications()->paginate(15)]);
    }

    /** Tandai dibaca lalu buka halaman terkait. */
    public function markRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? route('notifications.index'));
    }

    /** Tandai semua dibaca. */
    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
