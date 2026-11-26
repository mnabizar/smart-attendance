
@extends('layouts.dashboard')

@section('title', 'Tambah ' . $roleName)

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah {{ $roleName }}</h3>
    <p class="text-muted">
        Buat akun baru untuk {{ strtolower($roleName) }}.
    </p>
</div>

<div class="card content-card">
    <div class="card-body">

        <form action="{{ route('accounts.store', ['role' => $role]) }}"
              method="POST">

            @csrf

            @include('accounts.form', [
                'buttonText' => 'Simpan Akun'
            ])

        </form>

    </div>
</div>

@endsection
