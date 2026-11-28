
@extends('layouts.dashboard')

@section('title', 'Edit Kartu RFID')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit Kartu RFID</h3>
    <p class="text-muted">
        Perbarui UID atau pemilik kartu.
    </p>
</div>

<div class="card content-card">
    <div class="card-body">

        <form action="{{ route('rfid-cards.update', $rfidCard) }}"
              method="POST">

            @csrf
            @method('PUT')

            @include('rfid-cards.form', [
                'buttonText' => 'Perbarui Kartu'
            ])
        </form>

    </div>
</div>

@endsection
