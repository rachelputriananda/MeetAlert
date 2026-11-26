<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Google\Client;
use Google\Service\Calendar;

class GoogleCalendarController extends Controller
{
    public function redirect()
    {
        $client = new Client();

        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope(Calendar::CALENDAR_EVENTS);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return redirect($client->createAuthUrl());
    }

    public function callback(Request $request)
    {
        if (!$request->has('code')) {
            return redirect('/meetings')
                ->with('error', 'Koneksi Google Calendar dibatalkan.');
        }

        $client = new Client();

        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));

        $token = $client->fetchAccessTokenWithAuthCode(
            $request->code
        );

        if (isset($token['error'])) {
            return redirect('/meetings')
                ->with('error', 'Gagal menghubungkan Google Calendar.');
        }

        $user = Auth::user();

        $user->google_token = json_encode($token);
        $user->save();

        return redirect('/meetings')
            ->with('success', 'Google Calendar berhasil dihubungkan!');
    }
}
