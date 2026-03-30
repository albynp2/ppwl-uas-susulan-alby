<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MuaSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_date',
        'schedule_time',
        'mua_name',
        'location',
        'booking_code',
        'status',
    ];
}
