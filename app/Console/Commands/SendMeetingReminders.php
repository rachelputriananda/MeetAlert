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
        $this->ulangiAlarm();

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

                // Tandai jatuh tempo dulu: alarm di aplikasi membaca sent_at, jadi tidak boleh
                // tertahan oleh push yang gagal (HP tanpa izin notifikasi atau langganan kedaluwarsa).
                // Pengingat yang tertunda lebih dari 30 menit (mis. server mati) dicatat terlewat, tidak dibunyikan.
                $terlewat = Carbon::parse($notification->scheduled_at)->lt(Carbon::now()->subMinutes(30));

                $notification->update([
                    'sent_at' => Carbon::now(),
                    'is_read' => $terlewat,
                ]);

                if (!$terlewat) {
                    $this->kirimPush($user, $notification->message, $notification->id);
                }

                $berhasil++;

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

    /**
     * Pengingat yang sudah terkirim tapi belum dimatikan dikirim ulang tiap menit, paling lama 3 menit,
     * supaya HP yang terkunci tetap berbunyi dan bergetar seperti alarm.
     */
    private function ulangiAlarm(): void
    {
        $belumDimatikan = MeetingNotification::whereNotNull('sent_at')
            ->where('is_read', false)
            ->where('sent_at', '<=', Carbon::now()->subSeconds(50))
            ->where('sent_at', '>=', Carbon::now()->subMinutes(3)->subSeconds(50))
            ->get();

        foreach ($belumDimatikan as $notification) {
            $user = User::find($notification->user_id);
            if (!$user) {
                continue;
            }

            $this->kirimPush($user, 'Masih berbunyi: ' . $notification->message, $notification->id);
        }
    }

    /**
     * Kirim Web Push ke semua perangkat pengguna. Gagal di satu perangkat tidak menghentikan pengingat;
     * langganan yang sudah kedaluwarsa dihapus supaya tidak gagal terus.
     */
    private function kirimPush(User $user, string $message, int $notificationId): void
    {
        try {
            $reports = app(WebPushChannel::class)->send($user, new MeetingPushNotification($message));
        } catch (\Throwable $e) {
            Log::error('MeetAlert: Web Push gagal dikirim.', [
                'notification_id' => $notificationId,
                'error' => $e->getMessage(),
            ]);

            return;
        }

        if (empty($reports)) {
            Log::info('MeetAlert: Pengguna belum punya langganan notifikasi HP.', [
                'notification_id' => $notificationId,
                'user_id' => $user->id,
            ]);

            return;
        }

        foreach ($reports as $report) {
            if ($report->isSuccess()) {
                continue;
            }

            Log::warning('MeetAlert: Web Push ke satu perangkat gagal.', [
                'notification_id' => $notificationId,
                'alasan' => $report->getReason(),
                'kedaluwarsa' => $report->isSubscriptionExpired(),
            ]);

            if ($report->isSubscriptionExpired()) {
                $user->deletePushSubscription($report->getEndpoint());
            }
        }
    }
}
