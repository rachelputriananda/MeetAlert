<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\MeetingNotification;
use App\Models\Meeting;
use App\Models\User;
use App\Notifications\MeetingPushNotification;
use NotificationChannels\WebPush\WebPushChannel;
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
                $user = User::find($notification->user_id);

                if (!$user) {
                    throw new \RuntimeException(
                        'Pengguna ID ' . $notification->user_id .
                        ' tidak ditemukan.'
                    );
                }

                // Kirim Web Push dan ambil laporan aslinya.
                $reports = app(WebPushChannel::class)->send(
                    $user,
                    new MeetingPushNotification($notification->message)
                );

                // Tidak ada laporan berarti tidak ada subscription
                // yang berhasil diproses oleh channel.
                if (empty($reports)) {
                    $gagal++;

                    Log::error('MeetAlert: Tidak ada laporan Web Push.', [
                        'notification_id' => $notification->id,
                        'user_id' => $notification->user_id,
                        'keterangan' => 'Subscription kosong atau tidak ditemukan.',
                    ]);

                    continue;
                }

                $semuaBerhasil = true;

                foreach ($reports as $report) {
                    if (!$report->isSuccess()) {
                        $semuaBerhasil = false;

                        Log::error('MeetAlert: Web Push gagal.', [
                            'notification_id' => $notification->id,
                            'user_id' => $notification->user_id,
                            'alasan' => $report->getReason(),
                            'subscription_kedaluwarsa' =>
                                $report->isSubscriptionExpired(),
                            'status_http' =>
                                $report->getResponse()?->getStatusCode(),
                        ]);
                    }
                }

                // Jangan tandai terkirim jika ada laporan gagal.
                if (!$semuaBerhasil) {
                    $gagal++;
                    continue;
                }

                // Semua laporan berhasil.
                $notification->update([
                    'sent_at' => Carbon::now(),
                ]);

                $berhasil++;

                Log::info('MeetAlert: Web Push berhasil diterima layanan push.', [
                    'notification_id' => $notification->id,
                    'user_id' => $notification->user_id,
                    'jumlah_laporan' => count($reports),
                ]);

                // Proses agenda berulang.
                $meeting = Meeting::find($notification->meeting_id);

                if (!$meeting || $meeting->repeat_type === 'sekali') {
                    continue;
                }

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

                $meeting->update([
                    'meeting_date' => $waktuAgenda->format('Y-m-d'),
                ]);

                $waktuPengingat = $waktuAgenda->copy()->subMinutes(
                    $meeting->reminder_before_minutes
                );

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

                Log::error('MeetAlert: Gagal memproses pengingat.', [
                    'notification_id' => $notification->id,
                    'user_id' => $notification->user_id,
                    'error_class' => get_class($e),
                    'error_message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);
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
