
@extends('layouts.dashboard')

@section('title', 'Edit Perangkat')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit Perangkat ESP32</h3>
    <p class="text-muted">
        Perbarui informasi perangkat.
    </p>
</div>

<div class="card content-card">
    <div class="card-body">

        <form action="{{ route('devices.update', $device) }}"
            method="POST">

            @csrf
            @method('PUT')

            @include('devices.form', [
                'buttonText' => 'Perbarui Perangkat'
            ])

        </form>

    </div>
</div>

@endsection
