<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\MeetingNotification;
use App\Models\Meeting;
use App\Models\User;
use App\Notifications\MeetingPushNotification;
use Carbon\Carbon;

class SendMeetingReminders extends Command
{
    protected $signature = 'meetings:send-reminders';

    protected $description = 'Memproses dan mengirim pengingat meeting';

    public function handle()
    {
        $notifications = MeetingNotification::whereNull('sent_at')
            ->where('scheduled_at', '<=', Carbon::now())
            ->get();

        $berhasil = 0;
        $gagal = 0;

        foreach ($notifications as $notification) {
            try {
                // Cari pemilik pengingat.
                $user = User::find($notification->user_id);

                if (!$user) {
                    throw new \RuntimeException(
                        'Pengguna dengan ID ' .
                        $notification->user_id .
                        ' tidak ditemukan.'
                    );
                }

                // Kirim Web Push.
                $user->notify(
                    new MeetingPushNotification($notification->message)
                );

                // Catat bahwa proses pengiriman tidak menghasilkan exception.
                Log::info('MeetAlert: Proses Web Push selesai.', [
                    'notification_id' => $notification->id,
                    'user_id' => $notification->user_id,
                    'meeting_id' => $notification->meeting_id,
                ]);

                // Tandai pengingat sudah diproses.
                $notification->update([
                    'sent_at' => Carbon::now(),
                ]);

                $berhasil++;

                // Cari data agenda.
                $meeting = Meeting::find($notification->meeting_id);

                if (!$meeting || $meeting->repeat_type === 'sekali') {
                    continue;
                }

                // Tentukan jadwal berikutnya.
                $waktuAgenda = Carbon::parse(
                    $meeting->meeting_date . ' ' . $meeting->start_time
                );

                if ($meeting->repeat_type === 'harian') {
                    $waktuAgenda->addDay();
                } elseif ($meeting->repeat_type === 'mingguan') {
                    $waktuAgenda->addWeek();
                } else {
                    continue;
                }

                // Perbarui tanggal agenda.
                $meeting->update([
                    'meeting_date' => $waktuAgenda->format('Y-m-d'),
                ]);

                // Hitung waktu pengingat berikutnya.
                $waktuPengingat = $waktuAgenda->copy()->subMinutes(
                    $meeting->reminder_before_minutes
                );

                // Buat pengingat berikutnya.
                MeetingNotification::create([
                    'meeting_id' => $meeting->id,
                    'user_id' => $meeting->created_by,
                    'reminder_type' =>
                        $meeting->reminder_before_minutes == 0
                            ? 'Tepat waktu'
                            : $meeting->reminder_before_minutes . ' menit sebelumnya',
                    'message' => 'Pengingat: ' . $meeting->title,
                    'scheduled_at' => $waktuPengingat,
                    'is_read' => false,
                ]);

            } catch (\Throwable $e) {
                $gagal++;

                // Catat detail error ke laravel.log.
                Log::error('MeetAlert: Gagal memproses pengingat.', [
                    'notification_id' => $notification->id,
                    'user_id' => $notification->user_id,
                    'meeting_id' => $notification->meeting_id,
                    'error_class' => get_class($e),
                    'error_message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);

                $this->error(
                    'Gagal ID ' . $notification->id .
                    ' | ' . get_class($e) .
                    ' | ' . $e->getMessage()
                );
            }
        }

        Log::info('MeetAlert: Pemeriksaan pengingat selesai.', [
            'berhasil' => $berhasil,
            'gagal' => $gagal,
            'waktu' => Carbon::now()->toDateTimeString(),
        ]);

        $this->info($berhasil . ' pengingat berhasil diproses.');
        $this->info($gagal . ' pengingat gagal diproses.');

        return Command::SUCCESS;
    }
}
