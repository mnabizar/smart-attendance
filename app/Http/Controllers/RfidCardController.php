<?php

namespace App\Http\Controllers;

use App\Models\RfidCard;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

        $cards = $query->latest()->paginate(10)->withQueryString();

        return view('rfid-cards.index', compact('cards'));
    }

    public function create()
    {
        $students = Student::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rfid-cards.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'uid' => ['required', 'string', 'max:50', 'unique:rfid_cards,uid'],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['uid'] = strtoupper(trim($validated['uid']));

        RfidCard::create($validated);

        return redirect()->route('rfid-cards.index')
            ->with('success', 'Kartu RFID berhasil didaftarkan.');
    }

    public function edit(RfidCard $rfid_card)
    {
        $students = Student::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rfid-cards.edit', [
            'card' => $rfid_card,
            'students' => $students,
        ]);
    }

    public function update(Request $request, RfidCard $rfid_card)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'uid' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rfid_cards', 'uid')->ignore($rfid_card->id),
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['uid'] = strtoupper(trim($validated['uid']));

        $rfid_card->update($validated);

        return redirect()->route('rfid-cards.index')
            ->with('success', 'Data kartu RFID berhasil diperbarui.');
    }

    public function destroy(RfidCard $rfid_card)
    {
        // Nonaktifkan kartu agar riwayat absensi tetap aman.
        $rfid_card->update(['is_active' => false]);

        return redirect()->route('rfid-cards.index')
            ->with('success', 'Kartu RFID berhasil dinonaktifkan.');
    }
}
