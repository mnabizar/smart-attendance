<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    protected $fillable = [
        'school_entry_time',
        'tolerance_minutes',
        'absence_alert_minutes',
        'late_threshold',
        'observation_days',
    ];
}
