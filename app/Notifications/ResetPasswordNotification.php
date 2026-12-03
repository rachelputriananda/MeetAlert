<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = route('password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()]);
        $minutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        return (new MailMessage)
            ->subject('Buat password baru MeetAlert')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Kami menerima permintaan untuk membuat password baru akun MeetAlert Anda.')
            ->action('Buat password baru', $url)
            ->line("Tautan ini berlaku {$minutes} menit.")
            ->line('Bila Anda tidak memintanya, abaikan email ini. Password lama tetap berlaku.')
            ->salutation('Salam, MeetAlert');
    }
}
