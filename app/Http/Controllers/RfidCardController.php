<?php

namespace App\Http\Controllers;

use App\Models\RfidCard;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class RfidCardController extends Controller
{
    public function index(Request $request)
    {
        $query = RfidCard::with('student.schoolClass');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('uid', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('student_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $cards = $query->latest()->paginate(10)->withQueryString();

        return view('rfid-cards.index', compact('cards'));
    }

    public function create()
    {
        $students = Student::with('schoolClass')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rfid-cards.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'uid' => Str::upper(trim($request->uid ?? '')),
        ]);

        $validated = $request->validate([
            'student_id' => [
                'required',
                'exists:students,id',
            ],
            'uid' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-F0-9]+$/',
                'unique:rfid_cards,uid',
            ],
        ], [
            'uid.regex' => 'UID hanya boleh berisi karakter heksadesimal (0-9 dan A-F).',
            'uid.unique' => 'UID kartu ini sudah terdaftar.',
        ]);

        RfidCard::create([
            'student_id' => $validated['student_id'],
            'uid' => $validated['uid'],
            'is_active' => true,
        ]);

        return redirect()->route('rfid-cards.index')
            ->with('success', 'Kartu RFID berhasil didaftarkan.');
    }

    public function edit(RfidCard $rfidCard)
    {
        $students = Student::with('schoolClass')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rfid-cards.edit', compact('rfidCard', 'students'));
    }

    public function update(Request $request, RfidCard $rfidCard)
    {
        $request->merge([
            'uid' => Str::upper(trim($request->uid ?? '')),
        ]);

        $validated = $request->validate([
            'student_id' => [
                'required',
                'exists:students,id',
            ],
            'uid' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-F0-9]+$/',
                Rule::unique('rfid_cards', 'uid')->ignore($rfidCard->id),
            ],
        ], [
            'uid.regex' => 'UID hanya boleh berisi karakter heksadesimal (0-9 dan A-F).',
            'uid.unique' => 'UID kartu ini sudah terdaftar.',
        ]);

        $rfidCard->update([
            'student_id' => $validated['student_id'],
            'uid' => $validated['uid'],
        ]);

        return redirect()->route('rfid-cards.index')
            ->with('success', 'Data kartu RFID berhasil diperbarui.');
    }

    public function destroy(RfidCard $rfidCard)
    {
        // Nonaktifkan kartu, jangan hapus riwayat kepemilikannya.
        $rfidCard->update([
            'is_active' => false,
        ]);

        return redirect()->route('rfid-cards.index')
            ->with('success', 'Kartu RFID berhasil dinonaktifkan.');
    }

    public function activate(RfidCard $rfidCard)
    {
        $rfidCard->update([
            'is_active' => true,
        ]);

        return redirect()->route('rfid-cards.index')
            ->with('success', 'Kartu RFID berhasil diaktifkan kembali.');
    }
}
