<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use NotificationChannels\WebPush\HasPushSubscriptions;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasPushSubscriptions;

    // Alamat foto profil; null bila belum ada. Nama berkas ikut agar foto baru tidak tertahan cache.
    public function avatarUrl(): ?string
    {
        return $this->avatar_path
            ? route('profile.photo.show', ['user' => $this->id, 'v' => basename($this->avatar_path)])
            : null;
    }

    public function meetings()
    {
        return $this->hasMany(Meeting::class, 'created_by');
    }

    // Admin: ditandai di aplikasi, atau emailnya ada di ADMIN_EMAILS (admin pertama, tidak bisa dicabut dari aplikasi).
    public function isAdmin(): bool
    {
        return $this->is_admin || $this->isEnvAdmin();
    }

    public function isEnvAdmin(): bool
    {
        $emails = array_filter(array_map(fn ($e) => strtolower(trim($e)), explode(',', (string) config('app.admin_emails'))));

        return in_array(strtolower($this->email), $emails, true);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'disabled_at' => 'datetime',
        ];
    }
}
