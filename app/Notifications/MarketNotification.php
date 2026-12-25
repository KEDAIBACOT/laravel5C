<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** Pemberitahuan di dalam aplikasi: satu kalimat dan halaman tujuannya. */
class MarketNotification extends Notification
{
    /** @param string $path alamat relatif di aplikasi ini, misalnya /offers/1 */
    public function __construct(private string $message, private string $path) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['message' => $this->message, 'path' => $this->path];
    }
}
