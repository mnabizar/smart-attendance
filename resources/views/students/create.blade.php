
@extends('layouts.dashboard')

@section('title', 'Tambah Data Siswa')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold">Tambah Data Siswa</h2>
        <p class="text-muted">
            Masukkan identitas siswa sekaligus UID kartu RFID.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                @include('students.form')
            </form>
        </div>
    </div>
</div>
@endsection
