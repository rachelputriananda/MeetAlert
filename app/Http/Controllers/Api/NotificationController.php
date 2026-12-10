<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MeetingNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Mengambil daftar notifikasi pengguna
    public function index(Request $request)
    {
        $notifications = MeetingNotification::where('user_id', $request->user()->id)
            ->with('meeting:id,title,meeting_date,start_time')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Daftar notifikasi berhasil diambil.',
            'data' => $notifications,
        ]);
    }

    // Mematikan alarm
    public function matikan(Request $request, $id)
    {
        $notification = MeetingNotification::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $notification->update([
            'is_read' => true,
        ]);

        return response()->json([
            'message' => 'Pengingat berhasil dimatikan.',
        ]);
    }

    // Menunda alarm selama 5 menit
    public function tunda(Request $request, $id)
    {
        $notification = MeetingNotification::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $notification->update([
            'scheduled_at' => now()->addMinutes(5),
            'snoozed_until' => now()->addMinutes(5),
            'sent_at' => null,
            'is_read' => false,
        ]);

        return response()->json([
            'message' => 'Pengingat ditunda selama 5 menit.',
        ]);
    }

    // Memeriksa alarm yang sudah tiba waktunya
    public function checkAlarm(Request $request)
    {
        $notifications = MeetingNotification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->where(function ($query) {
                $query->whereNotNull('sent_at')
                    ->orWhereBetween('scheduled_at', [
                        now()->subMinutes(30),
                        now(),
                    ]);
            })
            ->get(['id', 'message']);

        return response()->json($notifications);
    }
}
