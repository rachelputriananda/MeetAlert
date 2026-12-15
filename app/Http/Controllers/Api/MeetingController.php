<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Models\MeetingNotification;
use App\Services\GoogleCalendarService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    // Daftar kegiatan milik akun yang sedang login.
    public function index()
    {
        $meetings = Meeting::where('created_by', auth()->id())
            ->orderByRaw("status = 'completed'")
            ->orderBy('meeting_date')
            ->orderBy('start_time')
            ->get();

        $sekarang = now();

        foreach ($meetings as $meeting) {
            $meeting->setAttribute(
                'display_status',
                $this->getDisplayStatus($meeting, $sekarang)
            );
        }

        return response()->json([
            'message' => 'Daftar kegiatan berhasil diambil.',
            'data' => $meetings,
        ]);
    }

    // Menambahkan kegiatan sekaligus membuat pengingat.
    public function store(
        Request $request,
        GoogleCalendarService $googleCalendar
    ) {
        $validated = $this->validateMeeting($request);

        $validated['created_by'] = auth()->id();
        $validated['end_time'] = null;
        $validated['location'] = null;

        $meeting = Meeting::create($validated);

        try {
            $googleCalendar->sync($meeting);
        } catch (\Throwable $e) {
            report($e);
        }

        $this->buatPengingat($meeting);

        return response()->json([
            'message' => 'Pengingat berhasil ditambahkan.',
            'data' => $meeting->fresh(),
        ], 201);
    }

    // Detail kegiatan.
    public function show(Meeting $meeting)
    {
        $this->authorizeOwner($meeting);

        $meeting->setAttribute(
            'display_status',
            $this->getDisplayStatus($meeting, now())
        );

        return response()->json([
            'data' => $meeting,
        ]);
    }

    // Mengubah kegiatan dan menjadwalkan ulang pengingat.
    public function update(
        Request $request,
        Meeting $meeting,
        GoogleCalendarService $googleCalendar
    ) {
        $this->authorizeOwner($meeting);

        $validated = $this->validateMeeting($request);

        $meeting->update($validated);

        try {
            $googleCalendar->sync($meeting);
        } catch (\Throwable $e) {
            report($e);
        }

        MeetingNotification::where('meeting_id', $meeting->id)
            ->whereNull('sent_at')
            ->delete();

        $this->buatPengingat($meeting);

        return response()->json([
            'message' => 'Pengingat berhasil diperbarui.',
            'data' => $meeting->fresh(),
        ]);
    }

    // Menandai kegiatan selesai.
    public function complete(Meeting $meeting)
    {
        $this->authorizeOwner($meeting);

        $meeting->update([
            'status' => 'completed',
        ]);

        return response()->json([
            'message' => 'Agenda berhasil ditandai selesai.',
            'data' => $meeting->fresh(),
        ]);
    }

    // Menghapus kegiatan.
    public function destroy(
        Meeting $meeting,
        GoogleCalendarService $googleCalendar
    ) {
        $this->authorizeOwner($meeting);

        try {
            $googleCalendar->delete($meeting);
        } catch (\Throwable $e) {
            report($e);
        }

        $meeting->delete();

        return response()->json([
            'message' => 'Pengingat berhasil dihapus.',
        ]);
    }

    private function validateMeeting(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'agenda' => 'nullable|string',
            'meeting_date' => 'required|date',
            'start_time' => 'required',
            'repeat_type' => 'required|in:sekali,harian,mingguan',
            'reminder_before_minutes' => 'required|integer|in:0,10,60,1440,2880',
        ]);
    }

    private function authorizeOwner(Meeting $meeting): void
    {
        abort_unless(
            $meeting->created_by == auth()->id(),
            403,
            'Anda tidak memiliki akses ke kegiatan ini.'
        );
    }

    private function getDisplayStatus(
        Meeting $meeting,
        Carbon $sekarang
    ): string {
        if ($meeting->status === 'completed') {
            return 'completed';
        }

        $waktuAgenda = Carbon::parse(
            $meeting->meeting_date . ' ' . $meeting->start_time
        );

        while (
            $waktuAgenda->lt($sekarang) &&
            $meeting->repeat_type !== 'sekali'
        ) {
            if ($meeting->repeat_type === 'harian') {
                $waktuAgenda->addDay();
            } elseif ($meeting->repeat_type === 'mingguan') {
                $waktuAgenda->addWeek();
            } else {
                break;
            }
        }

        if (
            $meeting->repeat_type === 'sekali' &&
            $waktuAgenda->lt($sekarang)
        ) {
            return 'overdue';
        }

        return $waktuAgenda->isToday() ? 'today' : 'in_progress';
    }

    // Membuat jadwal pengingat mengikuti aturan website.
    private function buatPengingat(Meeting $meeting): void
    {
        $waktuAgenda = Carbon::parse(
            $meeting->meeting_date . ' ' . $meeting->start_time
        );

        while (
            $waktuAgenda->isPast() &&
            $meeting->repeat_type !== 'sekali'
        ) {
            if ($meeting->repeat_type === 'harian') {
                $waktuAgenda->addDay();
            } elseif ($meeting->repeat_type === 'mingguan') {
                $waktuAgenda->addWeek();
            }
        }

        if ($waktuAgenda->isPast()) {
            return;
        }

        $waktuPengingat = $waktuAgenda->copy()->subMinutes(
            $meeting->reminder_before_minutes
        );

        if ($waktuPengingat->isFuture()) {
            MeetingNotification::create([
                'meeting_id' => $meeting->id,
                'user_id' => $meeting->created_by,
                'reminder_type' => $meeting->reminder_before_minutes == 0
                    ? 'Tepat waktu'
                    : $meeting->reminder_before_minutes . ' menit sebelumnya',
                'message' => 'Pengingat: ' . $meeting->title,
                'scheduled_at' => $waktuPengingat,
                'is_read' => false,
            ]);
        }
    }
}
