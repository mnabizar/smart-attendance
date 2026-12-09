<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAbsence extends Model
{
    protected $fillable = [
        'student_id',
        'recorded_by',
        'absence_date',
        'type',
        'reason',
    ];

    protected $casts = [
        'absence_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
