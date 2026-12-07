<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with([
            'schoolClass',
            'parent',
            'rfidCards'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_number', 'like', "%{$search}%")
                  ->orWhereHas('rfidCards', function ($rfid) use ($search) {
                      $rfid->where('uid', 'like', "%{$search}%");
                  });
            });
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        $parents = User::where('role', 'parent')
            ->orderBy('name')
            ->get();

        return view('students.create', compact('classes', 'parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:50',
                'unique:students,student_number',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'class_id' => [
                'required',
                'exists:classes,id',
            ],
            'parent_id' => [
                'nullable',
                'exists:users,id',
            ],
            'uid' => [
                'required',
                'string',
                'max:100',
                'unique:rfid_cards,uid',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $student = Student::create([
                'student_number' => $validated['student_number'],
                'name' => $validated['name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'address' => $validated['address'] ?? null,
                'class_id' => $validated['class_id'],
                'parent_id' => $validated['parent_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $student->rfidCards()->create([
                'uid' => strtoupper(trim($validated['uid'])),
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa dan UID RFID berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $student->load('rfidCards');

        $classes = SchoolClass::orderBy('class_name')->get();

        $parents = User::where('role', 'parent')
            ->orderBy('name')
            ->get();

        return view('students.edit', compact(
            'student',
            'classes',
            'parents'
        ));
    }

    public function update(Request $request, Student $student)
    {
        $student->load('rfidCards');

        $rfidCard = $student->rfidCards->first();

        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_number')->ignore($student->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'class_id' => [
                'required',
                'exists:classes,id',
            ],
            'parent_id' => [
                'nullable',
                'exists:users,id',
            ],
            'uid' => [
                'required',
                'string',
                'max:100',
                Rule::unique('rfid_cards', 'uid')->ignore($rfidCard?->id),
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        DB::transaction(function () use ($validated, $student, $rfidCard) {
            $student->update([
                'student_number' => $validated['student_number'],
                'name' => $validated['name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'address' => $validated['address'] ?? null,
                'class_id' => $validated['class_id'],
                'parent_id' => $validated['parent_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            if ($rfidCard) {
                $rfidCard->update([
                    'uid' => strtoupper(trim($validated['uid'])),
                    'is_active' => true,
                ]);
            } else {
                $student->rfidCards()->create([
                    'uid' => strtoupper(trim($validated['uid'])),
                    'is_active' => true,
                ]);
            }
        });

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa dan UID RFID berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
