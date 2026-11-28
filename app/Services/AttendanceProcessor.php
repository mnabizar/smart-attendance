<?php

namespace App\Services;

use App\Models\AttendanceSetting;
use Carbon\Carbon;

class AttendanceProcessor
{
    public function calculateStatus(?Carbon $checkIn = null): array
    {
        $checkIn = $checkIn ?? now();

        $setting = AttendanceSetting::firstOrCreate(
            ['id' => 1],
            [
                'school_entry_time' => '07:00:00',
                'tolerance_minutes' => 5,
                'absence_alert_minutes' => 15,
                'late_threshold' => 3,
                'observation_days' => 5,
            ]
        );

        $entryTime = Carbon::parse(
            $checkIn->toDateString() . ' ' . $setting->school_entry_time,
            config('app.timezone')
        );

        $deadline = $entryTime->copy()
            ->addMinutes($setting->tolerance_minutes);

        $isLate = $checkIn->greaterThan($deadline);

        $lateMinutes = $isLate
            ? max(0, $entryTime->diffInMinutes($checkIn, false))
            : 0;

        return [
            'status' => $isLate ? 'Terlambat' : 'Hadir',
            'late_minutes' => $lateMinutes,
        ];
    }

    public function getSetting(): AttendanceSetting
    {
        return AttendanceSetting::firstOrCreate(
            ['id' => 1],
            [
                'school_entry_time' => '07:00:00',
                'tolerance_minutes' => 5,
                'absence_alert_minutes' => 15,
                'late_threshold' => 3,
                'observation_days' => 5,
            ]
        );
    }
}
