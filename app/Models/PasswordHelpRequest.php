<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Permintaan bantuan lupa sandi yang ditangani admin (selama server belum mengirim email).
class PasswordHelpRequest extends Model
{
    protected $fillable = ['user_id', 'resolved_at'];

    protected $casts = ['resolved_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
