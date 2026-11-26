<?php

namespace App\Services;

use App\Models\Meeting;
use App\Models\User;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;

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
