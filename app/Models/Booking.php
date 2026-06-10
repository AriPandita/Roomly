<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'participants_count',
        'participants',
        'meeting_name',
        'start_time',
        'end_time',
        'status',
        'check_in_time',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    protected $appends = ['meeting_date', 'start_hour', 'end_hour'];

    public function getMeetingDateAttribute()
    {
        return $this->start_time?->format('Y-m-d');
    }

    public function getStartHourAttribute()
    {
        return $this->start_time?->format('H:i');
    }

    public function getEndHourAttribute()
    {
        return $this->end_time?->format('H:i');
    }
}
