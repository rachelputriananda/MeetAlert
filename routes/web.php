
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MeetingNotificationController;
use App\Http\Controllers\GoogleCalendarController;

Route::get('/', [LoginController::class, 'showLogin'])->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.process');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('meetings', MeetingController::class);

    // Ekspor agenda ke kalender HP
    Route::get('/meetings/{meeting}/calendar', [MeetingController::class, 'exportCalendar'])
        ->name('meetings.calendar');

    // Koneksi Google Calendar
    Route::get('/auth/google', [GoogleCalendarController::class, 'redirect'])
        ->name('google.redirect');

    Route::get('/auth/google/callback', [GoogleCalendarController::class, 'callback'])
        ->name('google.callback');

    // Notifikasi
    Route::get('/notifications', [MeetingNotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/notifications/check-alarm', [MeetingNotificationController::class, 'checkAlarm'])
        ->name('notifications.checkAlarm');

    Route::post('/notifications/{id}/matikan', [MeetingNotificationController::class, 'matikan'])
        ->name('notifications.matikan');

    Route::post('/notifications/{id}/tunda', [MeetingNotificationController::class, 'tunda'])
        ->name('notifications.tunda');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});
