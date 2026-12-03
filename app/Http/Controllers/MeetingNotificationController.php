<?php

namespace App\Http\Controllers;

use App\Models\MeetingNotification;
use Illuminate\Support\Facades\Auth;

class MeetingNotificationController extends Controller
{
    public function index()
    {
        $notifications = MeetingNotification::where(
            'user_id',
            Auth::id()
        )->latest()->get();

        return view('notifications.index', compact('notifications'));
    }

    public function matikan($id)
    {
        $notification = MeetingNotification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->update([
            'is_read' => true,
        ]);

        return back()->with('success', 'Pengingat berhasil dimatikan.');
    }

    public function tunda($id)
    {
        $notification = MeetingNotification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->update([
            'scheduled_at' => now()->addMinutes(5),
            'snoozed_until' => now()->addMinutes(5),
            'sent_at' => null,
            'is_read' => false,
        ]);

        return back()->with('success', 'Pengingat ditunda selama 5 menit.');
    }

    public function checkAlarm()
    {
        $notifications = MeetingNotification::where('user_id', Auth::id())
            ->whereNotNull('sent_at')
            ->where('is_read', false)
            ->get(['id', 'message']);

        return response()->json($notifications);
    }
}
