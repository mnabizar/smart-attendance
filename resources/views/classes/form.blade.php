
<div class="mb-3">
    <label class="form-label">Nama Kelas</label>

    <input type="text"
        name="class_name"
        class="form-control"
        value="{{ old('class_name', $schoolClass->class_name ?? '') }}"
        placeholder="Contoh: X RPL 1"
        maxlength="100"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Wali Kelas</label>

    <select name="homeroom_teacher_id" class="form-select">
        <option value="">-- Belum Ditentukan --</option>

        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}"
                @selected(
                    old(
                        'homeroom_teacher_id',
                        $schoolClass->homeroom_teacher_id ?? ''
                    ) == $teacher->id
                )>
                {{ $teacher->name }}
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        Hanya akun dengan role Guru yang ditampilkan.
    </small>
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('classes.index') }}" class="btn btn-secondary">
    Kembali
</a>
