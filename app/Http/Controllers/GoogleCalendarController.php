<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\GoogleCalendarService;
use Google\Client;
use Google\Service\Calendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GoogleCalendarController extends Controller
{
    // Status koneksi untuk profil dan penanda di navigasi.
    public function status(Request $request, GoogleCalendarService $google)
    {
        return response()->json(
            $google->status(Auth::user(), $request->boolean('fresh'))
        );
    }

    // Sambungkan Google Calendar (pengguna sudah masuk).
    public function redirect(Request $request)
    {
        if (!$this->configured()) {
            return redirect()->route('profile')
                ->with('error', 'Google Calendar belum disiapkan di server. Minta admin mengisi kredensial Google.');
        }

        $client = $this->client();
        $client->addScope(Calendar::CALENDAR_EVENTS);
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setState($this->newState($request, 'calendar'));

        return redirect($client->createAuthUrl());
    }

    // Masuk atau daftar dengan akun Google. Hanya scope dasar (openid, email, profil),
    // jadi tidak perlu verifikasi Google dan tidak perlu test user.
    public function login(Request $request)
    {
        if (!$this->configured()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Masuk dengan Google belum disiapkan di server.']);
        }

        $client = $this->client();
        $client->setScopes(['openid', 'email', 'profile']);
        $client->setPrompt('select_account');
        $client->setState($this->newState($request, 'login'));

        return redirect($client->createAuthUrl());
    }

    // Satu alamat callback untuk login dan kalender; jenisnya dibaca dari state yang dicocokkan dengan sesi.
    public function callback(Request $request)
    {
        $expected = $request->session()->pull('google_oauth_state');
        $state = (string) $request->query('state');
        $purpose = str_starts_with($state, 'login.') ? 'login' : 'calendar';
        $failRoute = $purpose === 'login' ? 'login' : 'profile';

        if (!$expected || !hash_equals($expected, $state)) {
            return redirect()->route($failRoute)
                ->with('error', 'Sesi Google kedaluwarsa. Silakan coba lagi.');
        }

        if (!$request->has('code')) {
            return redirect()->route($failRoute)
                ->with('error', $purpose === 'login' ? 'Masuk dengan Google dibatalkan.' : 'Koneksi Google Calendar dibatalkan.');
        }

        $client = $this->client();
        $token = $client->fetchAccessTokenWithAuthCode($request->query('code'));

        if (isset($token['error'])) {
            return redirect()->route($failRoute)
                ->with('error', $purpose === 'login' ? 'Gagal masuk dengan Google.' : 'Gagal menghubungkan Google Calendar.');
        }

        return $purpose === 'login'
            ? $this->finishLogin($request, $client, $token)
            : $this->finishCalendar($token);
    }

    private function finishLogin(Request $request, Client $client, array $token)
    {
        $payload = empty($token['id_token']) ? false : $client->verifyIdToken($token['id_token']);

        if (!$payload || empty($payload['email']) || empty($payload['email_verified'])) {
            return redirect()->route('login')
                ->with('error', 'Akun Google ini belum memiliki email yang terverifikasi.');
        }

        $user = User::where('email', $payload['email'])->first();

        if (!$user) {
            $user = User::create([
                'name' => $payload['name'] ?? Str::before($payload['email'], '@'),
                'email' => $payload['email'],
                // Akun Google tidak memakai password; isi acak supaya kolom wajib tetap terisi.
                'password' => Str::random(40),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    private function finishCalendar(array $token)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $user->google_token = json_encode($token);
        $user->save();
        GoogleCalendarService::forgetStatus($user);

        return redirect()->route('profile')
            ->with('success', 'Google Calendar berhasil dihubungkan. Agenda baru akan otomatis masuk ke kalender Anda.');
    }

    private function configured(): bool
    {
        return (bool) (config('services.google.client_id') && config('services.google.client_secret'));
    }

    private function client(): Client
    {
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));

        return $client;
    }

    private function newState(Request $request, string $purpose): string
    {
        $state = $purpose . '.' . Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        return $state;
    }
}
