
@extends('layouts.dashboard')

@section('title', 'Tambah Perangkat')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah Perangkat ESP32</h3>
    <p class="text-muted">
        Daftarkan perangkat baru untuk sistem absensi.
    </p>
</div>

<div class="card content-card">
    <div class="card-body">

        <form action="{{ route('devices.store') }}" method="POST">
            @csrf

            @include('devices.form', [
                'buttonText' => 'Simpan Perangkat'
            ])
        </form>

    </div>
</div>

@endsection
