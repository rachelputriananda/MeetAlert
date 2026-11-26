<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Meeting;
use App\Models\User;

#[Fillable([
    'meeting_id',
    'user_id',
    'reminder_type',
    'message',
    'scheduled_at',
    'sent_at',
    'is_read',
    'snoozed_until',
])]
class MeetingNotification extends Model
{
    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
