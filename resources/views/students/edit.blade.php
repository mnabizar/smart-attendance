
@extends('layouts.dashboard')

@section('title', 'Edit Data Siswa')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold">Edit Data Siswa</h2>
        <p class="text-muted">
            Perbarui identitas siswa dan UID kartu RFID.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('students.update', $student->id) }}" method="POST">
                @csrf
                @method('PUT')

                @include('students.form')
            </form>
        </div>
    </div>
</div>
@endsection
