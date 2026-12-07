
@extends('layouts.dashboard')

@section('title', 'Data Siswa')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Siswa</h2>
            <p class="text-muted mb-0">
                Kelola data siswa dan UID kartu RFID.
            </p>
        </div>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Tambah Siswa
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pencarian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('students.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari NIS, nama siswa, atau UID RFID..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">
                            Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Data Siswa --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daftar Siswa</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Tanggal Lahir</th>
                            <th>UID RFID</th>
                            <th>Kelas</th>
                            <th>Orang Tua</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td>
                                    {{ $students->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $student->student_number }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $student->name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $student->address ?: 'Alamat belum diisi' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $student->date_of_birth
                                        ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    @forelse ($student->rfidCards as $card)
                                        <span class="badge bg-info text-dark">
                                            {{ $card->uid }}
                                        </span>
                                    @empty
                                        <span class="text-muted">Belum ada UID</span>
                                    @endforelse
                                </td>

                                <td>
                                    {{ $student->schoolClass?->class_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $student->parent?->name ?? '-' }}
                                </td>

                                <td>
                                    @if ($student->is_active)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a
                                            href="{{ route('students.edit', $student->id) }}"
                                            class="btn btn-sm btn-warning"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('students.destroy', $student->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus siswa ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-danger"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    Belum ada data siswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $students->links() }}
            </div>
        </div>
    </div>

</div>

@endsection
