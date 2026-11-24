<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('student.schoolClass')->latest('attendance_date');

        if (auth()->user()->role === 'teacher') {
            $classIds = SchoolClass::where('homeroom_teacher_id', auth()->id())->pluck('id');
            $studentIds = Student::whereIn('class_id', $classIds)->pluck('id');
            $query->whereIn('student_id', $studentIds);
        } elseif (auth()->user()->role === 'parent') {
            $studentIds = Student::where('parent_id', auth()->id())->pluck('id');
            $query->whereIn('student_id', $studentIds);
        }

        if ($request->filled('date')) {
            $query->whereDate('attendance_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('attendance.index', [
            'attendances' => $query->paginate(20)->withQueryString(),
        ]);
    }
}
