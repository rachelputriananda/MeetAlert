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
        // Yang sudah jatuh tempo ikut berbunyi walau penjadwal server belum memprosesnya.
        $notifications = MeetingNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->where(fn ($q) => $q->whereNotNull('sent_at')
                ->orWhereBetween('scheduled_at', [now()->subMinutes(30), now()]))
            ->get(['id', 'message']);

        return response()->json($notifications);
    }
}
