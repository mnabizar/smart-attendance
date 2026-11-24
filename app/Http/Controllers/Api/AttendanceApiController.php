<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\Device;
use App\Models\RfidCard;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceApiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_code' => ['required', 'string', 'max:50'],
            'uid' => ['required', 'string', 'max:50'],
        ]);

        $deviceCode = strtoupper(trim($validated['device_code']));
        $uid = strtoupper(trim($validated['uid']));

        // 1. Periksa perangkat ESP32.
        $device = Device::where('device_code', $deviceCode)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan atau tidak aktif.',
            ], 404);
        }

        // Catat waktu komunikasi terakhir perangkat.
        $device->update([
            'last_seen_at' => now(),
        ]);

        // 2. Periksa kartu RFID.
        $card = RfidCard::with('student')
            ->where('uid', $uid)
            ->where('is_active', true)
            ->first();

        if (!$card || !$card->student || !$card->student->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Kartu RFID tidak terdaftar atau siswa tidak aktif.',
            ], 404);
        }

        $student = $card->student;
        $today = Carbon::today();

        // 3. Periksa apakah siswa sudah absen hari ini.
        $existingAttendance = Attendance::where('student_id', $student->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa sudah melakukan absensi hari ini.',
                'student' => $student->name,
                'status' => $existingAttendance->status,
                'check_in_time' => $existingAttendance->check_in_time,
            ], 409);
        }

        // 4. Ambil pengaturan absensi.
        $setting = AttendanceSetting::first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaturan absensi belum tersedia.',
            ], 500);
        }

        // 5. Hitung keterlambatan.
        $entryTime = Carbon::today()
            ->setTimeFromTimeString($setting->school_entry_time)
            ->addMinutes((int) $setting->tolerance_minutes);

        $currentTime = now();

        $lateMinutes = 0;

        if ($currentTime->greaterThan($entryTime)) {
            $lateMinutes = (int) $entryTime->diffInMinutes($currentTime);
        }

        $status = $lateMinutes > 0 ? 'Terlambat' : 'Hadir';

        // 6. Simpan absensi.
        $attendance = DB::transaction(function () use (
            $student,
            $device,
            $today,
            $currentTime,
            $status,
            $lateMinutes
        ) {
            return Attendance::create([
                'student_id' => $student->id,
                'device_id' => $device->id,
                'attendance_date' => $today->toDateString(),
                'check_in_time' => $currentTime->format('H:i:s'),
                'status' => $status,
                'late_minutes' => $lateMinutes,
            ]);
        });

        // 7. Kirim hasil ke ESP32.
        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil dicatat.',
            'student' => [
                'name' => $student->name,
                'student_number' => $student->student_number,
            ],
            'attendance' => [
                'date' => $attendance->attendance_date->format('Y-m-d'),
                'time' => $attendance->check_in_time,
                'status' => $attendance->status,
                'late_minutes' => $attendance->late_minutes,
            ],
        ], 201);
    }
}
