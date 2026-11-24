@extends('layouts.dashboard')
@section('title', 'Data Absensi')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div><h2 class="fw-bold mb-1">Data Absensi</h2><div class="muted">Riwayat kehadiran sesuai hak akses akun.</div></div>
</div>
<div class="card content-card"><div class="card-body">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3"><input type="date" name="date" class="form-control" value="{{ request('date') }}"></div>
        <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>@foreach(['Hadir','Terlambat','Izin','Sakit'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>@endforeach</select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
        <div class="col-md-2"><a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary w-100">Reset</a></div>
    </form>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Tanggal</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Jam Masuk</th><th>Status</th><th>Terlambat</th></tr></thead>
        <tbody>@forelse($attendances as $item)
            <tr>
                <td>{{ $item->attendance_date->format('d-m-Y') }}</td>
                <td>{{ $item->student->student_number }}</td>
                <td>{{ $item->student->name }}</td>
                <td>{{ $item->student->schoolClass->class_name }}</td>
                <td>{{ optional($item->check_in_time)->format('H:i:s') ?? '-' }}</td>
                <td><span class="badge {{ $item->status === 'Terlambat' ? 'text-bg-warning' : 'text-bg-success' }}">{{ $item->status }}</span></td>
                <td>{{ $item->late_minutes }} menit</td>
            </tr>
        @empty<tr><td colspan="7" class="text-center muted py-4">Data absensi tidak ditemukan.</td></tr>@endforelse</tbody>
    </table></div>
    {{ $attendances->links() }}
</div></div>
@endsection
