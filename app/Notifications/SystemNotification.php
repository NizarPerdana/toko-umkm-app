<?php

// Tujuan file: notifikasi dalam aplikasi (kanal database) untuk semua peristiwa.

namespace App\Notifications;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as Notifier;

class SystemNotification extends Notification
{
    public function __construct(private string $title, private string $message, private string $url = '/notifications')
    {
    }

    /** Kirim ke semua admin platform. */
    public static function toAdmins(string $title, string $message, string $url): void
    {
        Notifier::send(User::where('role', UserRole::ADMIN)->get(), new self($title, $message, $url));
    }

    /** Kanal pengiriman. */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** Isi yang disimpan; url berupa path relatif agar tetap benar bila domain berubah. */
    public function toArray(object $notifiable): array
    {
        return ['title' => $this->title, 'message' => $this->message, 'url' => $this->url];
    }
}
