<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with('homeroomTeacher')
            ->withCount('students')
            ->orderBy('class_name')
            ->paginate(10);

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')
            ->orderBy('name')
            ->get();

        return view('classes.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_name' => [
                'required',
                'string',
                'max:100',
                'unique:classes,class_name',
            ],
            'homeroom_teacher_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
        ]);

        SchoolClass::create($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        $teachers = User::where('role', 'teacher')
            ->orderBy('name')
            ->get();

        return view('classes.edit', compact('schoolClass', 'teachers'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'class_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('classes', 'class_name')->ignore($schoolClass->id),
            ],
            'homeroom_teacher_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
        ]);

        $schoolClass->update($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        // Jangan hapus kelas jika masih memiliki siswa.
        if ($schoolClass->students()->exists()) {
            return back()->withErrors([
                'class' => 'Kelas tidak dapat dihapus karena masih memiliki siswa.',
            ]);
        }

        $schoolClass->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
