
<div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="text"
           name="student_number"
           class="form-control"
           value="{{ old('student_number', $student->student_number ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Nama Siswa</label>
    <input type="text"
           name="name"
           class="form-control"
           value="{{ old('name', $student->name ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Kelas</label>
    <select name="class_id" class="form-select" required>
        <option value="">-- Pilih Kelas --</option>

        @foreach($classes as $class)
            <option value="{{ $class->id }}"
                @selected(old('class_id', $student->class_id ?? '') == $class->id)>
                {{ $class->class_name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Orang Tua</label>
    <select name="parent_id" class="form-select">
        <option value="">-- Belum Terhubung --</option>

        @foreach($parents as $parent)
            <option value="{{ $parent->id }}"
                @selected(old('parent_id', $student->parent_id ?? '') == $parent->id)>
                {{ $parent->name }} ({{ $parent->email }})
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Status Siswa</label>
    <select name="is_active" class="form-select" required>
        <option value="1"
            @selected((string) old('is_active', $student->is_active ?? 1) === '1')>
            Aktif
        </option>

        <option value="0"
            @selected((string) old('is_active', $student->is_active ?? 1) === '0')>
            Tidak Aktif
        </option>
    </select>
</div>
