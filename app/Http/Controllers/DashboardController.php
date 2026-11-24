<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceAlert;
use App\Models\SchoolClass;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // ==========================================
    // DASHBOARD ADMIN
    // ==========================================
    public function admin()
    {
        $today = Carbon::today();

        // Statistik dashboard
        $totalStudents = Student::where('is_active', true)->count();

        $totalClasses = SchoolClass::count();

        $presentToday = Attendance::whereDate('attendance_date', $today)
            ->whereIn('status', ['Hadir', 'Terlambat'])
            ->count();

        $lateToday = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'Terlambat')
            ->count();

        // Absensi terbaru hari ini
        $recentAttendances = Attendance::with('student.schoolClass')
            ->whereDate('attendance_date', $today)
            ->latest('check_in_time')
            ->take(10)
            ->get();

        // ======================================
        // GRAFIK ABSENSI 7 HARI TERAKHIR
        // ======================================

        $chartDates = collect(range(6, 0))->map(function ($day) use ($today) {
            return $today->copy()->subDays($day)->toDateString();
        });

        // Mengambil jumlah absensi berdasarkan tanggal dan status
        $chartRows = DB::table('attendances')
            ->select(
                'attendance_date',
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('attendance_date', [
                $chartDates->first(),
                $chartDates->last()
            ])
            ->groupBy('attendance_date', 'status')
            ->get();

        $attendanceLabels = [];
        $onTimeData = [];
        $lateData = [];

        foreach ($chartDates as $date) {

            // Label tanggal pada grafik
            $attendanceLabels[] = Carbon::parse($date)->format('d/m');

            $dayRows = $chartRows->where('attendance_date', $date);

            // Jumlah siswa hadir tepat waktu
            $onTimeData[] = (int) $dayRows
                ->where('status', 'Hadir')
                ->sum('total');

            // Jumlah siswa terlambat
            $lateData[] = (int) $dayRows
                ->where('status', 'Terlambat')
                ->sum('total');
        }

        return view('dashboard.admin', compact(
            'totalStudents',
            'totalClasses',
            'presentToday',
            'lateToday',
            'recentAttendances',
            'attendanceLabels',
            'onTimeData',
            'lateData'
        ));
    }


    // ==========================================
    // DASHBOARD GURU
    // ==========================================
    public function teacher()
    {
        $classIds = SchoolClass::where(
            'homeroom_teacher_id',
            auth()->id()
        )->pluck('id');

        $studentIds = Student::whereIn('class_id', $classIds)
            ->pluck('id');

        $today = Carbon::today();

        return view('dashboard.teacher', [
            'totalStudents' => $studentIds->count(),

            'presentToday' => Attendance::whereIn('student_id', $studentIds)
                ->whereDate('attendance_date', $today)
                ->whereIn('status', ['Hadir', 'Terlambat'])
                ->count(),

            'lateToday' => Attendance::whereIn('student_id', $studentIds)
                ->whereDate('attendance_date', $today)
                ->where('status', 'Terlambat')
                ->count(),

            'students' => Student::with('schoolClass')
                ->whereIn('id', $studentIds)
                ->orderBy('name')
                ->get(),

            'recentAttendances' => Attendance::with('student.schoolClass')
                ->whereIn('student_id', $studentIds)
                ->whereDate('attendance_date', $today)
                ->latest('check_in_time')
                ->take(10)
                ->get(),
        ]);
    }


    // ==========================================
    // DASHBOARD ORANG TUA
    // ==========================================
    public function parentDashboard()
    {
        $children = Student::where('parent_id', auth()->id())
            ->with('schoolClass')
            ->get();

        $studentIds = $children->pluck('id');

        $today = Carbon::today();

        return view('dashboard.parent', [
            'children' => $children,

            'todayAttendances' => Attendance::with('student')
                ->whereIn('student_id', $studentIds)
                ->whereDate('attendance_date', $today)
                ->get(),

            'history' => Attendance::with('student')
                ->whereIn('student_id', $studentIds)
                ->latest('attendance_date')
                ->latest('check_in_time')
                ->take(20)
                ->get(),

            'alerts' => AttendanceAlert::where('user_id', auth()->id())
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }
}
