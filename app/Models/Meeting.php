<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'meeting_date',
    'start_time',
    'end_time',
    'location',
    'agenda',
    'notes',
    'status',
    'created_by',
    'repeat_type',
    'reminder_before_minutes',
    'google_event_id',
])]
class Meeting extends Model
{
    //
}
