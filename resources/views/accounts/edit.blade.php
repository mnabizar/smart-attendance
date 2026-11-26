
@extends('layouts.dashboard')

@section('title', 'Edit ' . $roleName)

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit {{ $roleName }}</h3>
    <p class="text-muted">
        Perbarui informasi akun {{ $roleName }}.
    </p>
</div>

<div class="card content-card">
    <div class="card-body">

        <form action="{{ route('accounts.update', [
            'role' => $role,
            'user' => $user->id
        ]) }}" method="POST">

            @csrf
            @method('PUT')

            @include('accounts.form', [
                'buttonText' => 'Perbarui Akun'
            ])

        </form>

    </div>
</div>

@endsection
