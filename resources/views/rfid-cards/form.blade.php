
<div class="mb-3">
    <label class="form-label">Pilih Siswa</label>

    <select name="student_id" class="form-select" required>
        <option value="">-- Pilih Siswa --</option>

        @foreach($students as $student)
            <option value="{{ $student->id }}"
                @selected(
                    old(
                        'student_id',
                        $rfidCard->student_id ?? ''
                    ) == $student->id
                )>
                {{ $student->name }}
                - {{ $student->student_number }}
                ({{ $student->schoolClass?->class_name ?? 'Tanpa kelas' }})
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">UID Kartu RFID</label>

    <input type="text"
        name="uid"
        class="form-control text-uppercase"
        value="{{ old('uid', $rfidCard->uid ?? '') }}"
        placeholder="Contoh: A1B2C3D4"
        maxlength="100"
        required>

    <small class="text-muted">
        Tempelkan kartu ke RC522, lalu lihat UID pada Serial Monitor Arduino IDE.
        Masukkan UID tanpa spasi atau tanda pemisah.
    </small>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        {{ $buttonText }}
    </button>

    <a href="{{ route('rfid-cards.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</div>
