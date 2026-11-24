<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['schoolClass', 'parent']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_number', 'like', "%{$search}%");
            });
        }

        $students = $query->latest()
            ->paginate(10)
            ->withQueryString();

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
            'student_number' => 'required|string|max:30|unique:students,student_number',
            'name' => 'required|string|max:120',
            'class_id' => 'required|exists:classes,id',
            'parent_id' => 'nullable|exists:users,id',
            'is_active' => 'required|boolean',
        ]);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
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
        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'student_number')
                    ->ignore($student->id),
            ],
            'name' => 'required|string|max:120',
            'class_id' => 'required|exists:classes,id',
            'parent_id' => 'nullable|exists:users,id',
            'is_active' => 'required|boolean',
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
