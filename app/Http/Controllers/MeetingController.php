<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Services\GoogleCalendarService;

class MeetingController extends Controller
{
    public function index()
    {
        $meetings = Meeting::where('created_by', Auth::id())
            ->latest()
            ->get();

        return view('meetings.index', compact('meetings'));
    }

    public function create()
    {
        return view('meetings.create');
    }

    public function store(Request $request, GoogleCalendarService $googleCalendar)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'agenda' => 'nullable|string',
            'meeting_date' => 'required|date',
            'start_time' => 'required',
            'repeat_type' => 'required|in:sekali,harian,mingguan',
            'reminder_before_minutes' => 'required|integer|in:0,10,60,1440,2880',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['end_time'] = null;
        $validated['location'] = null;

        $meeting = Meeting::create($validated);

        // Sinkronkan agenda ke Google Calendar
        try {
            $googleCalendar->sync($meeting);
        } catch (\Throwable $e) {
            report($e);
        }

        $this->buatPengingat($meeting);

        return redirect()->route('meetings.index')
            ->with('success', 'Pengingat berhasil ditambahkan.');
    }

    public function show(Meeting $meeting)
    {
        $this->authorizeOwner($meeting);

        return view('meetings.show', compact('meeting'));
    }

    public function edit(Meeting $meeting)
    {
        $this->authorizeOwner($meeting);

        return view('meetings.edit', compact('meeting'));
    }

    public function update(
        Request $request,
        Meeting $meeting,
        GoogleCalendarService $googleCalendar
    ) {
        $this->authorizeOwner($meeting);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'agenda' => 'nullable|string',
            'meeting_date' => 'required|date',
            'start_time' => 'required',
            'repeat_type' => 'required|in:sekali,harian,mingguan',
            'reminder_before_minutes' => 'required|integer|in:0,10,60,1440,2880',
        ]);

        $meeting->update($validated);

        // Perbarui agenda di Google Calendar
        try {
            $googleCalendar->sync($meeting);
        } catch (\Throwable $e) {
            report($e);
        }

        MeetingNotification::where('meeting_id', $meeting->id)
            ->whereNull('sent_at')
            ->delete();

        $this->buatPengingat($meeting);

        return redirect()->route('meetings.index')
            ->with('success', 'Pengingat berhasil diperbarui.');
    }

    public function destroy(
        Meeting $meeting,
        GoogleCalendarService $googleCalendar
    ) {
        $this->authorizeOwner($meeting);

        // Hapus agenda dari Google Calendar
        try {
            $googleCalendar->delete($meeting);
        } catch (\Throwable $e) {
            report($e);
        }

        $meeting->delete();

        return redirect()->route('meetings.index')
            ->with('success', 'Pengingat berhasil dihapus.');
    }

    private function authorizeOwner(Meeting $meeting)
    {
        abort_unless($meeting->created_by == Auth::id(), 403);
    }

    // Ekspor agenda ke kalender HP
    public function exportCalendar(Meeting $meeting)
    {
        $this->authorizeOwner($meeting);

        $waktuMulai = Carbon::parse(
            $meeting->meeting_date . ' ' . $meeting->start_time
        );

        $waktuSelesai = $waktuMulai->copy()->addHour();

        $formatTanggal = function ($tanggal) {
            return $tanggal->copy()
                ->utc()
                ->format('Ymd\THis\Z');
        };

        $judul = preg_replace('/[\r\n]+/', ' ', $meeting->title);
        $agenda = preg_replace('/[\r\n]+/', ' ', $meeting->agenda ?? '');

        $isiKalender = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//MeetAlert//Smart Reminder System//ID',
            'CALSCALE:GREGORIAN',
            'BEGIN:VEVENT',
            'UID:meetalert-' . $meeting->id . '@meetalert.local',
            'DTSTAMP:' . $formatTanggal(now()),
            'DTSTART:' . $formatTanggal($waktuMulai),
            'DTEND:' . $formatTanggal($waktuSelesai),
            'SUMMARY:' . $judul,
            'DESCRIPTION:' . $agenda,
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        $konten = implode("\r\n", $isiKalender) . "\r\n";

        return response($konten, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="MeetAlert-' . $meeting->id . '.ics"',
        ]);
    }

    private function buatPengingat(Meeting $meeting)
    {
        $waktuAgenda = Carbon::parse(
            $meeting->meeting_date . ' ' . $meeting->start_time
        );

        // Cari jadwal berikutnya jika tanggal sudah lewat.
        while ($waktuAgenda->isPast() && $meeting->repeat_type !== 'sekali') {
            if ($meeting->repeat_type === 'harian') {
                $waktuAgenda->addDay();
            } elseif ($meeting->repeat_type === 'mingguan') {
                $waktuAgenda->addWeek();
            }
        }

        // Pengingat sekali yang sudah lewat tidak dijadwalkan.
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
