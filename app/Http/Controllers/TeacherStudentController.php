<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentAbsence;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class TeacherStudentController extends Controller
{
    /**
     * Mengambil siswa dari kelas yang diampu guru.
     */
    private function teacherStudents()
    {
        $classIds = SchoolClass::where(
            'homeroom_teacher_id',
            auth()->id()
        )->pluck('id');

        return Student::whereIn('class_id', $classIds)
            ->where('is_active', true);
    }

    /**
     * Daftar catatan izin dan sakit.
     */
    public function indexAbsences()
    {
        $studentIds = $this->teacherStudents()->pluck('id');

        $absences = StudentAbsence::with([
            'student.schoolClass',
            'teacher'
        ])
            ->whereIn('student_id', $studentIds)
            ->latest('absence_date')
            ->paginate(15);

        return view('teacher.absences.index', compact('absences'));
    }

    /**
     * Form input izin dan sakit.
     */
    public function createAbsence()
    {
        $students = $this->teacherStudents()
            ->with('schoolClass')
            ->orderBy('name')
            ->get();

        return view('teacher.absences.create', compact('students'));
    }

    /**
     * Simpan catatan izin atau sakit.
     */
    public function storeAbsence(Request $request)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')
                    ->where('is_active', true),
            ],
            'absence_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'type' => [
                'required',
                Rule::in(['izin', 'sakit']),
            ],
            'reason' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        // Pastikan siswa berasal dari kelas yang diampu guru.
        $student = $this->teacherStudents()
            ->where('id', $validated['student_id'])
            ->first();

        if (!$student) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'Siswa bukan bagian dari kelas yang Anda ampu.'
                ]);
        }

        // Cegah pencatatan izin/sakit ganda pada tanggal yang sama.
        $alreadyRecorded = StudentAbsence::where(
            'student_id',
            $student->id
        )
            ->whereDate('absence_date', $validated['absence_date'])
            ->exists();

        $attendanceExists = Attendance::where(
            'student_id',
            $student->id
        )
            ->whereDate('attendance_date', $validated['absence_date'])
            ->exists();

        if ($alreadyRecorded || $attendanceExists) {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'Siswa sudah memiliki catatan absensi pada tanggal tersebut.'
                ]);
        }

        StudentAbsence::create([
            'student_id' => $student->id,
            'recorded_by' => auth()->id(),
            'absence_date' => $validated['absence_date'],
            'type' => $validated['type'],
            'reason' => $validated['reason'] ?? null,
        ]);

        return redirect()
            ->route('teacher.absences.index')
            ->with('success', 'Data izin/sakit siswa berhasil disimpan.');
    }

    /**
     * Daftar siswa yang perlu perhatian.
     */
    public function concerns()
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

        // Mengambil sejumlah hari sekolah terakhir.
        $schoolDates = [];
        $date = today();

        while (count($schoolDates) < (int) $setting->observation_days) {
            if (!$date->isWeekend()) {
                $schoolDates[] = $date->toDateString();
            }

            $date->subDay();
        }

        $students = $this->teacherStudents()
            ->with('schoolClass')
            ->get();

        $studentIds = $students->pluck('id');

        $lateCounts = Attendance::select(
            'student_id',
            DB::raw('COUNT(*) as total')
        )
            ->whereIn('student_id', $studentIds)
            ->whereIn('attendance_date', $schoolDates)
            ->where('status', 'Terlambat')
            ->groupBy('student_id')
            ->pluck('total', 'student_id');

        $absenceCounts = StudentAbsence::select(
            'student_id',
            DB::raw('COUNT(*) as total')
        )
            ->whereIn('student_id', $studentIds)
            ->whereIn('absence_date', $schoolDates)
            ->groupBy('student_id')
            ->pluck('total', 'student_id');

        $concerns = $students->map(function ($student) use (
            $lateCounts,
            $absenceCounts,
            $setting
        ) {
            $student->late_count = (int) ($lateCounts[$student->id] ?? 0);
            $student->absence_count = (int) ($absenceCounts[$student->id] ?? 0);

            $student->needs_attention =
                $student->late_count >= (int) $setting->late_threshold
                || $student->absence_count >= 2;

            return $student;
        })->filter(function ($student) {
            return $student->needs_attention;
        })->values();

        return view('teacher.concerns.index', compact(
            'concerns',
            'setting'
        ));
    }
}
