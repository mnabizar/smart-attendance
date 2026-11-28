<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\Device;
use App\Models\RfidCard;
use App\Models\Student;
use App\Services\AttendanceAlertService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceApiController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi data dari ESP32.
        $validated = $request->validate([
            'device_code' => ['required', 'string', 'max:50'],
            'uid' => ['required', 'string', 'max:50'],
        ]);

        $deviceCode = strtoupper(trim($validated['device_code']));
        $uid = strtoupper(trim($validated['uid']));

        // 2. Periksa perangkat ESP32.
        $device = Device::where('device_code', $deviceCode)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan atau tidak aktif.',
            ], 404);
        }

        // Catat komunikasi terakhir perangkat.
        $device->update([
            'last_seen_at' => now(),
        ]);

        // 3. Periksa kartu RFID.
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

        // 4. Ambil pengaturan absensi dari dashboard.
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

        // 5. Ambil waktu sekarang.
        $currentTime = now();
        $today = $currentTime->toDateString();

        // Jam masuk resmi.
        $entryTime = Carbon::parse(
            $today . ' ' . $setting->school_entry_time,
            config('app.timezone')
        );

        // Batas akhir toleransi.
        $toleranceDeadline = $entryTime->copy()
            ->addMinutes((int) $setting->tolerance_minutes);

        // 6. Tentukan status kehadiran.
        $isLate = $currentTime->greaterThan($toleranceDeadline);

        // Menit keterlambatan dihitung sejak jam masuk resmi.
        $lateMinutes = $isLate
            ? max(0, (int) floor(
                ($currentTime->timestamp - $entryTime->timestamp) / 60
            ))
            : 0;

        $status = $isLate ? 'Terlambat' : 'Hadir';

        // 7. Simpan absensi dan notifikasi.
        $result = DB::transaction(function () use (
            $student,
            $device,
            $today,
            $currentTime,
            $status,
            $lateMinutes
        ) {
            // Kunci data siswa untuk mencegah dua tap bersamaan.
            $lockedStudent = Student::whereKey($student->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedStudent || !$lockedStudent->is_active) {
                return [
                    'duplicate' => false,
                    'invalid_student' => true,
                ];
            }

            // Periksa absensi yang sudah ada.
            $existingAttendance = Attendance::where(
                'student_id',
                $lockedStudent->id
            )
                ->whereDate('attendance_date', $today)
                ->first();

            if ($existingAttendance) {
                return [
                    'duplicate' => true,
                    'attendance' => $existingAttendance,
                ];
            }

            // Simpan data absensi.
            $attendance = Attendance::create([
                'student_id' => $lockedStudent->id,
                'device_id' => $device->id,
                'attendance_date' => $today,
                'check_in_time' => $currentTime->format('H:i:s'),
                'status' => $status,
                'late_minutes' => $lateMinutes,
            ]);

            // Buat notifikasi untuk orang tua.
            app(AttendanceAlertService::class)
                ->notifyAttendance($attendance);

            return [
                'duplicate' => false,
                'invalid_student' => false,
                'attendance' => $attendance,
            ];
        });

        // 8. Periksa hasil transaksi.
        if ($result['invalid_student'] ?? false) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak aktif.',
            ], 404);
        }

        if ($result['duplicate']) {
            $existing = $result['attendance'];

            return response()->json([
                'success' => false,
                'message' => 'Siswa sudah melakukan absensi hari ini.',
                'student' => $student->name,
                'status' => $existing->status,
                'check_in_time' => $existing->check_in_time,
            ], 409);
        }

        $attendance = $result['attendance'];

        // 9. Kirim respons kepada ESP32.
        return response()->json([
            'success' => true,
            'message' => $status === 'Terlambat'
                ? 'Absensi berhasil. Siswa terlambat.'
                : 'Absensi berhasil. Siswa hadir tepat waktu.',

            'student' => [
                'name' => $student->name,
                'student_number' => $student->student_number,
            ],

            'attendance' => [
                'date' => $today,
                'time' => $currentTime->format('H:i:s'),
                'status' => $status,
                'late_minutes' => $lateMinutes,
            ],
        ], 201);
    }
}
