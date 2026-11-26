
@extends('layouts.dashboard')

@section('title', 'Tambah Kelas')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah Kelas</h3>
    <p class="text-muted">Tambahkan kelas baru ke sistem.</p>
</div>

<div class="card content-card">
    <div class="card-body">
        <form action="{{ route('classes.store') }}" method="POST">
            @csrf

            @include('classes.form', [
                'buttonText' => 'Simpan Kelas'
            ])
        </form>
    </div>
</div>

@endsection
