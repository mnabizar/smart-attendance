
@php
    $student = $student ?? null;
    $rfidCard = $student?->rfidCards?->first();
@endphp

<div class="row">
    {{-- NIS --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Nomor Induk Siswa (NIS)</label>
        <input
            type="text"
            name="student_number"
            class="form-control @error('student_number') is-invalid @enderror"
            value="{{ old('student_number', $student?->student_number) }}"
            placeholder="Masukkan NIS"
            required
        >
        @error('student_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nama --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Lengkap Siswa</label>
        <input
            type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $student?->name) }}"
            placeholder="Masukkan nama siswa"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Tanggal Lahir --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input
            type="date"
            name="date_of_birth"
            class="form-control @error('date_of_birth') is-invalid @enderror"
            value="{{ old('date_of_birth', $student?->date_of_birth ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}"
        >
        @error('date_of_birth')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- UID RFID --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">UID Kartu RFID</label>
        <input
            type="text"
            name="uid"
            class="form-control @error('uid') is-invalid @enderror"
            value="{{ old('uid', $rfidCard?->uid) }}"
            placeholder="Contoh: A1B2C3D4"
            required
        >
        <small class="text-muted">
            Masukkan UID kartu RFID yang akan digunakan oleh siswa.
        </small>
        @error('uid')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Kelas --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Kelas</label>
        <select
            name="class_id"
            class="form-select @error('class_id') is-invalid @enderror"
            required
        >
            <option value="">-- Pilih Kelas --</option>
            @foreach ($classes as $class)
                <option
                    value="{{ $class->id }}"
                    {{ old('class_id', $student?->class_id) == $class->id ? 'selected' : '' }}
                >
                    {{ $class->class_name }}
                </option>
            @endforeach
        </select>
        @error('class_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Orang Tua --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Orang Tua / Wali</label>
        <select
            name="parent_id"
            class="form-select @error('parent_id') is-invalid @enderror"
        >
            <option value="">-- Pilih Orang Tua --</option>
            @foreach ($parents as $parent)
                <option
                    value="{{ $parent->id }}"
                    {{ old('parent_id', $student?->parent_id) == $parent->id ? 'selected' : '' }}
                >
                    {{ $parent->name }}
                </option>
            @endforeach
        </select>
        @error('parent_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Alamat --}}
    <div class="col-md-12 mb-3">
        <label class="form-label">Alamat Rumah</label>
        <textarea
            name="address"
            class="form-control @error('address') is-invalid @enderror"
            rows="3"
            placeholder="Masukkan alamat lengkap siswa"
        >{{ old('address', $student?->address) }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Status Siswa</label>
        <select
            name="is_active"
            class="form-select @error('is_active') is-invalid @enderror"
            required
        >
            <option value="1" {{ old('is_active', $student?->is_active ?? 1) == 1 ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="0" {{ old('is_active', $student?->is_active ?? 1) == 0 ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>
        @error('is_active')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Batal
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        Simpan Data Siswa
    </button>
</div>
