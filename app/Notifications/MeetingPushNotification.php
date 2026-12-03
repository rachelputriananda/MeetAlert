<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class MeetingPushNotification extends Notification
{
    use Queueable;

    protected string $pesan;

    public function __construct(string $pesan)
    {
        $this->pesan = $pesan;
    }

    public function via(object $notifiable): array
    {
        return [WebPushChannel::class];
    }

    public function toWebPush(
        object $notifiable,
        mixed $notification
    ): WebPushMessage {

        return (new WebPushMessage)
            ->title('MeetAlert')
            ->body($this->pesan)
            ->icon('/icons/icon-192.png')
            ->badge('/icons/icon-192.png')
            ->tag('meetalert-reminder')
            ->renotify()
            // Getar panjang seperti alarm; satu-satunya "bunyi" yang diizinkan saat HP terkunci adalah notifikasi sistem.
            ->vibrate([600, 250, 600, 250, 600, 250, 1000])
            ->requireInteraction()
            ->data([
                'url' => '/notifications'
            ]);
    }
}
