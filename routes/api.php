<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MeetingController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\NotificationController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/google-login', [AuthController::class, 'googleLogin']);

Route::middleware('auth:sanctum')->group(function () {
    // Akun
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Foto profil
    Route::get('/profile/photo', [ProfileController::class, 'show']);
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto']);
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto']);

    // Kegiatan
    Route::get('/meetings', [MeetingController::class, 'index']);
    Route::post('/meetings', [MeetingController::class, 'store']);
    Route::get('/meetings/{meeting}', [MeetingController::class, 'show']);
    Route::put('/meetings/{meeting}', [MeetingController::class, 'update']);
    Route::patch('/meetings/{meeting}/complete', [MeetingController::class, 'complete']);
    Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy']);

    // Notifikasi dan alarm
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/matikan', [NotificationController::class, 'matikan']);
    Route::post('/notifications/{id}/tunda', [NotificationController::class, 'tunda']);
    Route::get('/notifications/check-alarm', [NotificationController::class, 'checkAlarm']);
});
