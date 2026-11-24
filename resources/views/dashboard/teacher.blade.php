@extends('layouts.dashboard')
@section('title', 'Dashboard Guru')
@section('content')
<div class="mb-4"><h2 class="fw-bold mb-1">Dashboard Guru</h2><div class="muted">Monitoring kehadiran siswa pada kelas yang Anda ampu.</div></div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="muted">Total Siswa</div><div class="display-6 fw-semibold">{{ $totalStudents }}</div></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="muted">Hadir Hari Ini</div><div class="display-6 fw-semibold">{{ $presentToday }}</div></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="muted">Terlambat Hari Ini</div><div class="display-6 fw-semibold">{{ $lateToday }}</div></div></div></div>
</div>
<div class="card content-card mb-4"><div class="card-body">
    <h5 class="fw-bold mb-3">Daftar Siswa</h5>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Status</th></tr></thead>
        <tbody>@forelse($students as $student)
            <tr><td>{{ $student->student_number }}</td><td>{{ $student->name }}</td><td>{{ $student->schoolClass->class_name }}</td><td><span class="badge text-bg-success">Aktif</span></td></tr>
        @empty<tr><td colspan="4" class="text-center muted">Belum ada siswa di kelas Anda.</td></tr>@endforelse</tbody>
    </table></div>
</div></div>
<div class="card content-card"><div class="card-body">
    <h5 class="fw-bold mb-3">Absensi Hari Ini</h5>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Siswa</th><th>Jam</th><th>Status</th></tr></thead>
        <tbody>@forelse($recentAttendances as $item)
            <tr><td>{{ $item->student->name }}</td><td>{{ optional($item->check_in_time)->format('H:i') ?? '-' }}</td><td>{{ $item->status }}</td></tr>
        @empty<tr><td colspan="3" class="text-center muted">Belum ada data.</td></tr>@endforelse</tbody>
    </table></div>
</div></div>
@endsection
