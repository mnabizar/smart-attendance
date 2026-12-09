
@extends('layouts.dashboard')

@section('title', 'Input Izin dan Sakit')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Input Izin dan Sakit Siswa</h2>
        <p class="text-muted">
            Catat informasi siswa yang tidak dapat mengikuti kegiatan sekolah.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('teacher.absences.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Siswa</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Pilih Siswa --</option>

                        @foreach ($students as $student)
                            <option
                                value="{{ $student->id }}"
                                {{ old('student_id') == $student->id ? 'selected' : '' }}
                            >
                                {{ $student->student_number }} -
                                {{ $student->name }}
                                ({{ $student->schoolClass?->class_name ?? '-' }})
                            </option>
                        @endforeach
                    </select>

                    @error('student_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input
                        type="date"
                        name="absence_date"
                        class="form-control"
                        value="{{ old('absence_date', date('Y-m-d')) }}"
                        max="{{ date('Y-m-d') }}"
                        required
                    >

                    @error('absence_date')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Keterangan</label>
                    <select name="type" class="form-select" required>
                        <option value="">-- Pilih Keterangan --</option>
                        <option value="izin" {{ old('type') == 'izin' ? 'selected' : '' }}>
                            Izin
                        </option>
                        <option value="sakit" {{ old('type') == 'sakit' ? 'selected' : '' }}>
                            Sakit
                        </option>
                    </select>

                    @error('type')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Alasan / Keterangan</label>
                    <textarea
                        name="reason"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan alasan izin atau sakit siswa"
                    >{{ old('reason') }}</textarea>

                    @error('reason')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a
                        href="{{ route('teacher.absences.index') }}"
                        class="btn btn-secondary"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
