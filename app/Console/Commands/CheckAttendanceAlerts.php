<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\AttendanceAlert;
use App\Models\Student;
use App\Services\AttendanceProcessor;
use App\Services\AttendanceAlertService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckAttendanceAlerts extends Command
{
    protected $signature = 'attendance:check-alerts';

    protected $description = 'Memeriksa siswa belum hadir dan keterlambatan berulang';

    public function handle(
        AttendanceProcessor $processor,
        AttendanceAlertService $alertService
    ): int {

        // 1. Ambil pengaturan dari dashboard.
        $setting = $processor->getSetting();

        $today = today();

        // 2. Hitung waktu peringatan siswa belum hadir.
        $alertTime = Carbon::parse(
            $today->toDateString() . ' ' . $setting->school_entry_time
        )->addMinutes(
            (int) $setting->absence_alert_minutes
        );

        // 3. Periksa siswa belum hadir setelah batas waktu.
        if (now()->greaterThanOrEqualTo($alertTime)) {

            $students = Student::where('is_active', true)
                ->whereNotNull('parent_id')
                ->get();

            foreach ($students as $student) {

                // Periksa apakah siswa sudah melakukan absensi.
                $hasAttendance = Attendance::where(
                    'student_id',
                    $student->id
                )
                    ->whereDate('attendance_date', $today)
                    ->exists();

                if ($hasAttendance) {
                    continue;
                }

                // Cegah notifikasi belum hadir dikirim berulang.
                $alreadyNotified = AttendanceAlert::where(
                    'student_id',
                    $student->id
                )
                    ->where('user_id', $student->parent_id)
                    ->where('type', 'absence')
                    ->whereDate('created_at', $today)
                    ->exists();

                if (!$alreadyNotified) {

                    $alertService->notifyAbsence($student);

                    $this->info(
                        'Peringatan belum hadir dibuat untuk: '
                        . $student->name
                    );
                }
            }
        }

        // 4. Ambil periode pengamatan berdasarkan hari sekolah.
        $schoolDates = [];

        $date = $today->copy();

        while (count($schoolDates) < (int) $setting->observation_days) {

            // Sabtu dan Minggu tidak dihitung.
            if (!$date->isWeekend()) {
                $schoolDates[] = $date->toDateString();
            }

            $date->subDay();
        }

        // 5. Periksa keterlambatan berulang.
        $students = Student::where('is_active', true)
            ->whereNotNull('parent_id')
            ->get();

        foreach ($students as $student) {

            $lateCount = Attendance::where(
                'student_id',
                $student->id
            )
                ->whereIn('attendance_date', $schoolDates)
                ->where('status', 'Terlambat')
                ->count();

            // Periksa apakah jumlah keterlambatan mencapai batas.
            if ($lateCount < (int) $setting->late_threshold) {
                continue;
            }

            // Cegah notifikasi keterlambatan berulang dikirim berkali-kali.
            $alreadyNotified = AttendanceAlert::where(
                'student_id',
                $student->id
            )
                ->where('user_id', $student->parent_id)
                ->where('type', 'repeated_late')
                ->whereDate('created_at', $today)
                ->exists();

            if (!$alreadyNotified) {

                $alertService->notifyRepeatedLate(
                    $student,
                    $lateCount,
                    (int) $setting->observation_days
                );

                $this->info(
                    'Peringatan keterlambatan berulang dibuat untuk: '
                    . $student->name
                );
            }
        }

        $this->info('Pemeriksaan peringatan absensi selesai.');

        return self::SUCCESS;
    }
}
