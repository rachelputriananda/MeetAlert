<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MeetingNotificationController;
use App\Http\Controllers\GoogleCalendarController;

// Halaman Login
Route::get('/', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Halaman hukum (dibutuhkan layar persetujuan Google)
Route::view('/privasi', 'legal.privasi')->name('legal.privacy');
Route::view('/ketentuan', 'legal.ketentuan')->name('legal.terms');

// Masuk/daftar dengan Google + callback bersama (login dan kalender), di luar grup auth
Route::get('/auth/google/login', [GoogleCalendarController::class, 'login'])
    ->middleware('guest')
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleCalendarController::class, 'callback'])
    ->name('google.callback');

// Lupa sandi (tamu saja)
Route::middleware('guest')->group(function () {
    Route::get('/lupa-sandi', [\App\Http\Controllers\PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-sandi', [\App\Http\Controllers\PasswordResetController::class, 'send'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/sandi-baru/{token}', [\App\Http\Controllers\PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/sandi-baru', [\App\Http\Controllers\PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

// Halaman Daftar
Route::get('/register', [LoginController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [LoginController::class, 'register'])
    ->name('register.process');

Route::middleware('auth')->group(function () {

    // Dashboard Kalender
    Route::get('/dashboard', function () {

        $meetings = Meeting::where('created_by', Auth::id())
            ->get([
                'id',
                'title',
                'meeting_date',
                'start_time',
                'end_time',
                'location',
                'agenda',
                'notes',
                'repeat_type',
                'reminder_before_minutes',
                'status'
            ]);

        return view('dashboard', compact('meetings'));

    })->name('dashboard');

    // Data Meeting
    Route::resource('meetings', MeetingController::class);

    // Tandai agenda selesai
    Route::post('/meetings/{meeting}/complete', [MeetingController::class, 'complete'])
        ->name('meetings.complete');

    // Ekspor agenda ke kalender HP
    Route::get('/meetings/{meeting}/calendar', [MeetingController::class, 'exportCalendar'])
        ->name('meetings.calendar');

    // Koneksi Google Calendar
    Route::get('/auth/google', [GoogleCalendarController::class, 'redirect'])
        ->name('google.redirect');


    Route::get('/google/status', [GoogleCalendarController::class, 'status'])
        ->name('google.status');

    // Profil: identitas, status Google Calendar, izin perangkat
    Route::view('/profil', 'profile')->name('profile');
    Route::post('/profil/foto', [\App\Http\Controllers\ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profil/foto', [\App\Http\Controllers\ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::get('/foto/{user}', [\App\Http\Controllers\ProfileController::class, 'photo'])->name('profile.photo.show');

    // Notifikasi
    Route::get('/notifications', [MeetingNotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/notifications/check-alarm', [MeetingNotificationController::class, 'checkAlarm'])
        ->name('notifications.checkAlarm');

    Route::post('/notifications/{id}/matikan', [MeetingNotificationController::class, 'matikan'])
        ->name('notifications.matikan');

    Route::post('/notifications/{id}/tunda', [MeetingNotificationController::class, 'tunda'])
        ->name('notifications.tunda');

    // Web Push: Simpan langganan perangkat
    Route::post('/push-subscriptions', function (Request $request) {

        $request->validate([
            'endpoint' => 'required|url',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        $request->user()->updatePushSubscription(
            $request->input('endpoint'),
            $request->input('keys.p256dh'),
            $request->input('keys.auth')
        );

        return response()->json([
            'success' => true,
            'message' => 'Langganan notifikasi berhasil disimpan.'
        ]);
    })->name('push-subscriptions.store');

    // Web Push: Hapus langganan perangkat
    Route::delete('/push-subscriptions', function (Request $request) {

        $request->validate([
            'endpoint' => 'required|url',
        ]);

        $request->user()->deletePushSubscription(
            $request->input('endpoint')
        );

        return response()->json([
            'success' => true,
            'message' => 'Langganan notifikasi berhasil dihapus.'
        ]);
    })->name('push-subscriptions.destroy');

    // Admin: kelola pengguna
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AdminController::class, 'index'])->name('index');
        Route::get('/pengguna', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
        Route::get('/pengguna/{user}', [\App\Http\Controllers\AdminController::class, 'show'])->name('users.show');
        Route::post('/pengguna/{user}/admin', [\App\Http\Controllers\AdminController::class, 'toggleAdmin'])->name('users.admin');
        Route::post('/pengguna/{user}/status', [\App\Http\Controllers\AdminController::class, 'toggleDisabled'])->name('users.status');
        Route::post('/pengguna/{user}/password', [\App\Http\Controllers\AdminController::class, 'resetPassword'])->name('users.password');
        Route::delete('/pengguna/{user}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('users.destroy');
        Route::post('/lupa-sandi/{helpRequest}/tutup', [\App\Http\Controllers\AdminController::class, 'dismissHelp'])->name('help.dismiss');
    });

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});
