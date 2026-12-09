
@extends('layouts.dashboard')

@section('title', 'Siswa Perlu Perhatian')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Siswa Perlu Perhatian</h2>
        <p class="text-muted">
            Daftar siswa dengan frekuensi keterlambatan atau izin/sakit yang perlu dipantau.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Batas Keterlambatan</div>
                    <h3 class="fw-bold mb-0">
                        {{ $setting->late_threshold }} kali
                    </h3>
                    <small class="text-muted">
                        Dalam {{ $setting->observation_days }} hari sekolah
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Batas Izin / Sakit</div>
                    <h3 class="fw-bold mb-0">2 kali</h3>
                    <small class="text-muted">
                        Dalam {{ $setting->observation_days }} hari sekolah
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daftar Siswa yang Perlu Dipantau</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Total Terlambat</th>
                            <th>Total Izin / Sakit</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($concerns as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $student->student_number }}</td>

                                <td>{{ $student->name }}</td>

                                <td>
                                    {{ $student->schoolClass?->class_name ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ $student->late_count }} kali
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $student->absence_count }} kali
                                    </span>
                                </td>

                                <td>
                                    @if ($student->late_count >= $setting->late_threshold)
                                        <span class="badge bg-danger">
                                            Sering Terlambat
                                        </span>
                                    @endif

                                    @if ($student->absence_count >= 2)
                                        <span class="badge bg-warning text-dark">
                                            Sering Izin / Sakit
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-check-circle fs-3 d-block mb-2"></i>
                                    Belum ada siswa yang masuk kategori perlu perhatian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
