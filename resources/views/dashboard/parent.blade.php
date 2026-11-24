@extends('layouts.dashboard')
@section('title', 'Dashboard Orang Tua')
@section('content')
<div class="mb-4"><h2 class="fw-bold mb-1">Dashboard Orang Tua</h2><div class="muted">Pantau kehadiran anak Anda.</div></div>
<div class="row g-3 mb-4">
@forelse($children as $child)
    @php($today = $todayAttendances->firstWhere('student_id', $child->id))
    <div class="col-md-6"><div class="card stat-card h-100"><div class="card-body">
        <div class="muted small">{{ $child->schoolClass->class_name }}</div>
        <h4 class="fw-bold">{{ $child->name }}</h4>
        <div class="mt-3">Status hari ini:
            @if($today)
                <span class="badge {{ $today->status === 'Terlambat' ? 'text-bg-warning' : 'text-bg-success' }}">{{ $today->status }}</span>
                <div class="small muted mt-2">Jam masuk: {{ optional($today->check_in_time)->format('H:i:s') ?? '-' }}</div>
            @else
                <span class="badge text-bg-secondary">Belum ada catatan</span>
            @endif
        </div>
    </div></div></div>
@empty
    <div class="col-12"><div class="alert alert-info">Belum ada data anak yang terhubung dengan akun Anda. Hubungi admin sekolah.</div></div>
@endforelse
</div>
<div class="card content-card mb-4"><div class="card-body">
    <h5 class="fw-bold mb-3">Riwayat Kehadiran</h5>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Tanggal</th><th>Nama Anak</th><th>Jam Masuk</th><th>Status</th></tr></thead>
        <tbody>@forelse($history as $item)
            <tr><td>{{ $item->attendance_date->format('d-m-Y') }}</td><td>{{ $item->student->name }}</td><td>{{ optional($item->check_in_time)->format('H:i') ?? '-' }}</td><td>{{ $item->status }}</td></tr>
        @empty<tr><td colspan="4" class="text-center muted">Belum ada riwayat absensi.</td></tr>@endforelse</tbody>
    </table></div>
</div></div>
<div class="card content-card"><div class="card-body">
    <h5 class="fw-bold mb-3">Notifikasi</h5>
    @forelse($alerts as $alert)
        <div class="border-bottom py-2"><div class="fw-semibold">{{ $alert->title }}</div><div>{{ $alert->message }}</div><small class="muted">{{ $alert->created_at->format('d-m-Y H:i') }}</small></div>
    @empty<div class="muted">Belum ada notifikasi.</div>@endforelse
</div></div>
@endsection
