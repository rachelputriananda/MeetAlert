<?php

namespace App\Services;

use App\Models\Meeting;
use App\Models\User;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Illuminate\Support\Facades\Cache;

class GoogleCalendarService
{
    private function getClient(User $user): Client
    {
        $client = new Client();

        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));

        $token = json_decode($user->google_token, true);

        $client->setAccessToken($token);

        if ($client->isAccessTokenExpired() && !empty($token['refresh_token'])) {
            $newToken = $client->fetchAccessTokenWithRefreshToken(
                $token['refresh_token']
            );

            $token = array_merge($token, $newToken);

            $user->google_token = json_encode($token);
            $user->save();

            $client->setAccessToken($token);
        }

        return $client;
    }

    public function sync(Meeting $meeting): void
    {
        $user = User::find($meeting->created_by);

        if (!$user || !$user->google_token) {
            return;
        }

        $client = $this->getClient($user);
        $calendar = new Calendar($client);

        $start = \Carbon\Carbon::parse(
            $meeting->meeting_date . ' ' . $meeting->start_time
        );

        $end = $start->copy()->addHour();

        $eventData = [
            'summary' => $meeting->title,
            'description' => $meeting->agenda ?? '',
            'start' => [
                'dateTime' => $start->toRfc3339String(),
                'timeZone' => 'Asia/Jakarta',
            ],
            'end' => [
                'dateTime' => $end->toRfc3339String(),
                'timeZone' => 'Asia/Jakarta',
            ],
            'reminders' => [
                'useDefault' => false,
                'overrides' => [
                    [
                        'method' => 'popup',
                        'minutes' => (int) $meeting->reminder_before_minutes,
                    ],
                ],
            ],
        ];

        // Pengaturan pengulangan agenda
        if ($meeting->repeat_type === 'harian') {
            $eventData['recurrence'] = [
                'RRULE:FREQ=DAILY',
            ];
        } elseif ($meeting->repeat_type === 'mingguan') {
            $eventData['recurrence'] = [
                'RRULE:FREQ=WEEKLY',
            ];
        }

        $event = new Event($eventData);

        if ($meeting->google_event_id) {
            $calendar->events->update(
                'primary',
                $meeting->google_event_id,
                $event
            );
        } else {
            $createdEvent = $calendar->events->insert('primary', $event);

            $meeting->google_event_id = $createdEvent->getId();
            $meeting->save();
        }
    }

    /**
     * Status koneksi Google Calendar untuk profil: benar-benar mencoba memanggil API,
     * jadi token yang dicabut atau kedaluwarsa tanpa refresh token terbaca "tidak terhubung".
     * Hasil disimpan 10 menit supaya halaman tidak menunggu Google setiap kali dibuka.
     *
     * @return array{connected: bool, reason: string}
     */
    public function status(User $user, bool $fresh = false): array
    {
        // Kunci ikut berubah saat kredensial atau token berubah, supaya status lama tidak bertahan lewat redeploy.
        $key = self::statusKey($user);

        if ($fresh) {
            Cache::forget($key);
        }

        return Cache::remember($key, now()->addMinutes(10), function () use ($user) {
            if (!config('services.google.client_id')) {
                return ['connected' => false, 'reason' => 'Belum disiapkan di server. Minta admin mengisi kredensial Google.'];
            }

            if (!$user->google_token) {
                return ['connected' => false, 'reason' => 'Belum dihubungkan.'];
            }

            try {
                $token = json_decode($user->google_token, true) ?: [];

                $probe = new Client();
                $probe->setAccessToken($token);

                if (empty($token['refresh_token']) && $probe->isAccessTokenExpired()) {
                    return ['connected' => false, 'reason' => 'Sesi Google sudah habis. Hubungkan ulang.'];
                }

                $calendar = new Calendar($this->getClient($user));
                // Scope MeetAlert hanya calendar.events, jadi periksa lewat daftar acara (calendars.get butuh izin baca kalender).
                $calendar->events->listEvents('primary', ['maxResults' => 1]);

                return ['connected' => true, 'reason' => 'Agenda baru ikut tersimpan di Google Calendar.'];
            } catch (\Throwable $e) {
                report($e);

                return ['connected' => false, 'reason' => 'Google menolak akses. Hubungkan ulang.'];
            }
        });
    }

    public static function forgetStatus(User $user): void
    {
        Cache::forget(self::statusKey($user));
    }

    private static function statusKey(User $user): string
    {
        return 'google-status:' . $user->id . ':' . md5(config('services.google.client_id') . '|' . $user->google_token);
    }

    public function delete(Meeting $meeting): void
    {
        if (!$meeting->google_event_id) {
            return;
        }

        $user = User::find($meeting->created_by);

        if (!$user || !$user->google_token) {
            return;
        }

        $client = $this->getClient($user);
        $calendar = new Calendar($client);

        $calendar->events->delete(
            'primary',
            $meeting->google_event_id
        );
    }
}
