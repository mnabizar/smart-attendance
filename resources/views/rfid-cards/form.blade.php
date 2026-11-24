
<div class="mb-3">
    <label class="form-label">Nama Siswa</label>
    <select name="student_id" class="form-select" required>
        <option value="">-- Pilih Siswa --</option>

        @foreach($students as $student)
            <option value="{{ $student->id }}"
                @selected(old('student_id', $card->student_id ?? '') == $student->id)>
                {{ $student->name }} - {{ $student->student_number }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">UID Kartu RFID</label>
    <input type="text" name="uid" class="form-control"
        value="{{ old('uid', $card->uid ?? '') }}"
        placeholder="Contoh: A1B2C3D4"
        maxlength="50" required>
    <small class="text-muted">
        Masukkan UID kartu RFID yang diperoleh dari Serial Monitor ESP32.
    </small>
</div>

<div class="mb-3">
    <label class="form-label">Status Kartu</label>
    <select name="is_active" class="form-select" required>
        <option value="1"
            @selected((string) old('is_active', $card->is_active ?? 1) === '1')>
            Aktif
        </option>
        <option value="0"
            @selected((string) old('is_active', $card->is_active ?? 1) === '0')>
            Nonaktif
        </option>
    </select>
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('rfid-cards.index') }}" class="btn btn-secondary">
    Kembali
</a>
