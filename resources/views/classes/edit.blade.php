
@extends('layouts.dashboard')

@section('title', 'Edit Kelas')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit Kelas</h3>
    <p class="text-muted">Perbarui nama kelas atau wali kelas.</p>
</div>

<div class="card content-card">
    <div class="card-body">
        <form action="{{ route('classes.update', $schoolClass) }}"
            method="POST">

            @csrf
            @method('PUT')

            @include('classes.form', [
                'buttonText' => 'Perbarui Kelas'
            ])
        </form>
    </div>
</div>

@endsection
