
@extends('layouts.dashboard')

@section('title', 'Daftar Izin dan Sakit')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Daftar Izin dan Sakit</h2>
            <p class="text-muted mb-0">
                Riwayat siswa yang izin atau sakit.
            </p>
        </div>

        <a href="{{ route('teacher.absences.create') }}" class="btn btn-primary">
            + Input Izin / Sakit
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Keterangan</th>
                            <th>Alasan</th>
                            <th>Dicatat Oleh</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($absences as $absence)
                            <tr>
                                <td>{{ $absences->firstItem() + $loop->index }}</td>

                                <td>
                                    {{ $absence->absence_date->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $absence->student->student_number }}
                                </td>

                                <td>
                                    {{ $absence->student->name }}
                                </td>

                                <td>
                                    {{ $absence->student->schoolClass?->class_name ?? '-' }}
                                </td>

                                <td>
                                    @if ($absence->type === 'izin')
                                        <span class="badge bg-warning text-dark">Izin</span>
                                    @else
                                        <span class="badge bg-info text-dark">Sakit</span>
                                    @endif
                                </td>

                                <td>{{ $absence->reason ?: '-' }}</td>

                                <td>{{ $absence->teacher?->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Belum ada catatan izin atau sakit.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $absences->links() }}
        </div>
    </div>

</div>
@endsection
