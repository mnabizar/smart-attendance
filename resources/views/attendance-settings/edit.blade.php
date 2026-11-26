
@extends('layouts.dashboard')

@section('title', 'Pengaturan Absensi')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Pengaturan Absensi</h3>
    <p class="text-muted mb-0">
        Atur jam masuk sekolah dan ketentuan keterlambatan siswa.
    </p>
</div>

<div class="row">
    <div class="col-lg-8">

        <div class="card content-card">
            <div class="card-body">

                <form action="{{ route('attendance-settings.update') }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-clock me-2"></i>
                        Waktu Masuk Sekolah
                    </h5>

                    <div class="mb-3">
                        <label class="form-label">
                            Jam Masuk Sekolah
                        </label>

                        <input type="time"
                            name="school_entry_time"
                            class="form-control"
                            value="{{ old(
                                'school_entry_time',
                                substr($setting->school_entry_time, 0, 5)
                            ) }}"
                            required>

                        <small class="text-muted">
                            Waktu resmi dimulainya kegiatan sekolah.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Toleransi Keterlambatan (Menit)
                        </label>

                        <input type="number"
                            name="tolerance_minutes"
                            class="form-control"
                            min="0"
                            max="180"
                            value="{{ old(
                                'tolerance_minutes',
                                $setting->tolerance_minutes
                            ) }}"
                            required>

                        <small class="text-muted">
                            Contoh: jam masuk 07.00 dengan toleransi 5 menit
                            berarti siswa masih dianggap hadir tepat waktu
                            sampai pukul 07.05.
                        </small>
                    </div>

                    <hr>

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-bell me-2"></i>
                        Peringatan Ketidakhadiran
                    </h5>

                    <div class="mb-4">
                        <label class="form-label">
                            Waktu Peringatan Siswa Belum Hadir (Menit)
                        </label>

                        <input type="number"
                            name="absence_alert_minutes"
                            class="form-control"
                            min="1"
                            max="300"
                            value="{{ old(
                                'absence_alert_minutes',
                                $setting->absence_alert_minutes
                            ) }}"
                            required>

                        <small class="text-muted">
                            Contoh: 15 menit berarti sistem dapat memberikan
                            peringatan jika siswa belum tercatat hadir
                            15 menit setelah jam masuk sekolah.
                        </small>
                    </div>

                    <hr>

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Deteksi Keterlambatan Berulang
                    </h5>

                    <div class="mb-3">
                        <label class="form-label">
                            Batas Jumlah Keterlambatan
                        </label>

                        <input type="number"
                            name="late_threshold"
                            class="form-control"
                            min="1"
                            max="30"
                            value="{{ old(
                                'late_threshold',
                                $setting->late_threshold
                            ) }}"
                            required>

                        <small class="text-muted">
                            Jumlah keterlambatan yang memicu status perhatian.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Periode Pengamatan (Hari Sekolah)
                        </label>

                        <input type="number"
                            name="observation_days"
                            class="form-control"
                            min="1"
                            max="30"
                            value="{{ old(
                                'observation_days',
                                $setting->observation_days
                            ) }}"
                            required>

                        <small class="text-muted">
                            Contoh: 5 hari sekolah untuk mengevaluasi
                            keterlambatan berulang.
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Pengaturan
                        </button>

                        <a href="{{ route('dashboard.admin') }}"
                            class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <div class="col-lg-4 mt-4 mt-lg-0">

        <div class="card content-card">
            <div class="card-body">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Ringkasan Aturan
                </h5>

                <div class="mb-3">
                    <small class="text-muted">Jam Masuk</small>
                    <h4 class="fw-bold">
                        {{ substr($setting->school_entry_time, 0, 5) }}
                    </h4>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Batas Toleransi</small>
                    <h4 class="fw-bold">
                        {{ $setting->tolerance_minutes }} menit
                    </h4>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Peringatan Belum Hadir</small>
                    <h4 class="fw-bold">
                        {{ $setting->absence_alert_minutes }} menit
                    </h4>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Batas Keterlambatan</small>
                    <h4 class="fw-bold">
                        {{ $setting->late_threshold }} kali
                    </h4>
                </div>

                <div>
                    <small class="text-muted">Periode Pengamatan</small>
                    <h4 class="fw-bold">
                        {{ $setting->observation_days }} hari sekolah
                    </h4>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
