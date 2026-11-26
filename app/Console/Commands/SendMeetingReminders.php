<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MeetingNotification;
use App\Models\Meeting;
use Carbon\Carbon;

class SendMeetingReminders extends Command
{
    protected $signature = 'meetings:send-reminders';

    protected $description = 'Memproses pengingat yang sudah waktunya';

    public function handle()
    {
        $notifications = MeetingNotification::whereNull('sent_at')
            ->where('scheduled_at', '<=', Carbon::now())
            ->get();

        foreach ($notifications as $notification) {

            $notification->update([
                'sent_at' => Carbon::now(),
            ]);

            $meeting = Meeting::find($notification->meeting_id);

            if (!$meeting || $meeting->repeat_type === 'sekali') {
                continue;
            }

            $waktuAgenda = Carbon::parse(
                $meeting->meeting_date . ' ' . $meeting->start_time
            );

            // Tentukan jadwal berikutnya.
            if ($meeting->repeat_type === 'harian') {
                $waktuAgenda->addDay();
            } elseif ($meeting->repeat_type === 'mingguan') {
                $waktuAgenda->addWeek();
            }

            // Perbarui tanggal agenda.
            $meeting->update([
                'meeting_date' => $waktuAgenda->format('Y-m-d'),
            ]);

            $waktuPengingat = $waktuAgenda->copy()->subMinutes(
                $meeting->reminder_before_minutes
            );

            // Buat pengingat berikutnya.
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

        $this->info(
            $notifications->count() . ' pengingat berhasil diproses.'
        );

        return Command::SUCCESS;
    }
}
