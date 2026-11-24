
@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')

{{-- ==========================================
     HEADER DASHBOARD
========================================== --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
        <div class="muted">
            Ringkasan aktivitas absensi sekolah hari ini.
        </div>
    </div>

    <span class="badge text-bg-primary p-2">
        {{ now()->translatedFormat('l, d F Y') }}
    </span>
</div>


{{-- ==========================================
     STATISTIK DASHBOARD
========================================== --}}
<div class="row g-3 mb-4">

    @foreach([
        ['Total Siswa', $totalStudents, 'bi-people'],
        ['Total Kelas', $totalClasses, 'bi-building'],
        ['Hadir Hari Ini', $presentToday, 'bi-check-circle'],
        ['Terlambat Hari Ini', $lateToday, 'bi-clock']
    ] as [$label, $value, $icon])

        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="muted small">
                                {{ $label }}
                            </div>

                            <div class="display-6 fw-semibold">
                                {{ $value }}
                            </div>
                        </div>

                        <i class="bi {{ $icon }} fs-2 text-primary"></i>
                    </div>

                </div>
            </div>
        </div>

    @endforeach

</div>


{{-- ==========================================
     MANAJEMEN DATA
========================================== --}}
<div class="card content-card mb-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Manajemen Data</h5>

        <div class="row g-3">

            {{-- Kelola Data Siswa --}}
            <div class="col-md-6 col-lg-4">

                <div class="border rounded p-3 h-100">

                    <div class="d-flex align-items-center mb-3">

                        <i class="bi bi-people fs-2 text-primary me-3"></i>

                        <div>
                            <h6 class="fw-bold mb-1">
                                Data Siswa
                            </h6>

                            <small class="muted">
                                Kelola informasi siswa sekolah.
                            </small>
                        </div>

                    </div>

                    <a href="{{ route('students.index') }}"
                       class="btn btn-primary w-100">

                        <i class="bi bi-person-lines-fill me-1"></i>
                        Kelola Data Siswa

                    </a>

                </div>

            </div>

        </div>

    </div>
</div>


{{-- ==========================================
     GRAFIK KEHADIRAN SISWA
========================================== --}}
<div class="card content-card mb-4">
    <div class="card-body">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

            <div>
                <h5 class="fw-bold mb-1">
                    Grafik Kehadiran Siswa
                </h5>

                <p class="muted small mb-0">
                    Statistik kehadiran dan keterlambatan selama 7 hari terakhir.
                </p>
            </div>

            <span class="badge text-bg-light border mt-2 mt-md-0">
                7 Hari Terakhir
            </span>

        </div>

        {{-- Area Grafik --}}
        <div style="position: relative; height: 320px; width: 100%;">
            <canvas id="attendanceChart"></canvas>
        </div>

    </div>
</div>


{{-- ==========================================
     ABSENSI TERBARU
========================================== --}}
<div class="card content-card">
    <div class="card-body">

        <h5 class="fw-bold mb-3">
            Absensi Terbaru Hari Ini
        </h5>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentAttendances as $item)

                        <tr>

                            <td>
                                {{ $item->student?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $item->student?->schoolClass?->class_name ?? '-' }}
                            </td>

                            <td>
                                {{ optional($item->check_in_time)->format('H:i:s') ?? '-' }}
                            </td>

                            <td>

                                @if($item->status === 'Terlambat')

                                    <span class="badge text-bg-warning">
                                        Terlambat
                                    </span>

                                @else

                                    <span class="badge text-bg-success">
                                        {{ $item->status }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center muted py-4">
                                Belum ada absensi hari ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection


{{-- ==========================================
     JAVASCRIPT GRAFIK CHART.JS
========================================== --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('attendanceChart');

    if (!canvas) {
        return;
    }

    const labels = @json($attendanceLabels);
    const onTimeData = @json($onTimeData);
    const lateData = @json($lateData);

    new Chart(canvas, {

        type: 'bar',

        data: {
            labels: labels,

            datasets: [

                {
                    label: 'Hadir',
                    data: onTimeData,
                    backgroundColor: '#198754',
                    borderColor: '#198754',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.7
                },

                {
                    label: 'Terlambat',
                    data: lateData,
                    backgroundColor: '#ffc107',
                    borderColor: '#ffc107',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.7
                }

            ]
        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {

                legend: {
                    position: 'top',

                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                },

                tooltip: {
                    enabled: true
                }

            },

            scales: {

                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0
                    },

                    title: {
                        display: true,
                        text: 'Jumlah Siswa'
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Tanggal'
                    },

                    grid: {
                        display: false
                    }
                }

            }

        }

    });

});
</script>

@endpush
