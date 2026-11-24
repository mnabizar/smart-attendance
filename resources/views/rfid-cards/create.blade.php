
@extends('layouts.dashboard')

@section('title', 'Tambah Kartu RFID')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Tambah Kartu RFID</h3>
    <p class="text-muted">Hubungkan UID kartu dengan data siswa.</p>
</div>

<div class="card content-card">
    <div class="card-body">
        <form action="{{ route('rfid-cards.store') }}" method="POST">
            @csrf
            @include('rfid-cards.form', [
                'buttonText' => 'Simpan Kartu'
            ])
        </form>
    </div>
</div>
@endsection
