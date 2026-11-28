<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AttendanceAlert;
use App\Models\Student;

class AttendanceAlertService
{
    public function notifyAttendance(Attendance $attendance): void
    {
        $student = Student::find($attendance->student_id);

        if (!$student || !$student->parent_id) {
            return;
        }

        $isLate = $attendance->status === 'Terlambat';

        $title = $isLate
            ? 'Pemberitahuan Siswa Terlambat'
            : 'Absensi Berhasil';

        $message = $isLate
            ? $student->name . ' tercatat terlambat masuk sekolah. '
                . 'Keterlambatan: ' . $attendance->late_minutes . ' menit.'
            : $student->name . ' telah melakukan absensi dan tercatat hadir tepat waktu.';

        AttendanceAlert::create([
            'student_id' => $student->id,
            'user_id' => $student->parent_id,
            'type' => $isLate ? 'late' : 'attendance',
            'title' => $title,
            'message' => $message,
        ]);
    }

    public function notifyAbsence(Student $student): void
    {
        if (!$student->parent_id) {
            return;
        }

        $alreadyNotified = AttendanceAlert::where(
            'student_id',
            $student->id
        )
            ->where('user_id', $student->parent_id)
            ->where('type', 'absence')
            ->whereDate('created_at', today())
            ->exists();

        if ($alreadyNotified) {
            return;
        }

        AttendanceAlert::create([
            'student_id' => $student->id,
            'user_id' => $student->parent_id,
            'type' => 'absence',
            'title' => 'Peringatan Siswa Belum Hadir',
            'message' => $student->name
                . ' belum tercatat melakukan absensi hari ini. '
                . 'Silakan konfirmasi kehadiran siswa.',
        ]);
    }

    public function notifyRepeatedLate(
        Student $student,
        int $lateCount,
        int $observationDays
    ): void {
        if (!$student->parent_id) {
            return;
        }

        $alreadyNotified = AttendanceAlert::where(
            'student_id',
            $student->id
        )
            ->where('user_id', $student->parent_id)
            ->where('type', 'repeated_late')
            ->whereDate('created_at', today())
            ->exists();

        if ($alreadyNotified) {
            return;
        }

        AttendanceAlert::create([
            'student_id' => $student->id,
            'user_id' => $student->parent_id,
            'type' => 'repeated_late',
            'title' => 'Peringatan Keterlambatan Berulang',
            'message' => $student->name
                . ' sudah terlambat ' . $lateCount
                . ' kali dalam ' . $observationDays
                . ' hari sekolah terakhir.',
        ]);
    }
}
