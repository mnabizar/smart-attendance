<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use Illuminate\Http\Request;

class AttendanceSettingController extends Controller
{
    public function edit()
    {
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

        return view('attendance-settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_entry_time' => [
                'required',
                'date_format:H:i',
            ],
            'tolerance_minutes' => [
                'required',
                'integer',
                'min:0',
                'max:180',
            ],
            'absence_alert_minutes' => [
                'required',
                'integer',
                'min:1',
                'max:300',
            ],
            'late_threshold' => [
                'required',
                'integer',
                'min:1',
                'max:30',
            ],
            'observation_days' => [
                'required',
                'integer',
                'min:1',
                'max:30',
            ],
        ]);

        $setting = AttendanceSetting::firstOrCreate(
            ['id' => 1],
            $validated
        );

        $setting->update($validated);

        return redirect()->route('attendance-settings.edit')
            ->with('success', 'Pengaturan absensi berhasil diperbarui.');
    }
}
