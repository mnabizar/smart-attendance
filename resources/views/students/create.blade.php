
@extends('layouts.dashboard')

@section('content')
<div class="container py-4">

    <h2>Tambah Siswa</h2>
    <p class="text-muted">Masukkan informasi siswa baru.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            @if($classes->isEmpty())
                <div class="alert alert-warning">
                    Belum ada kelas. Tambahkan kelas terlebih dahulu.
                </div>
            @else
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf

                    @include('students.form')

                    <button type="submit" class="btn btn-primary">
                        Simpan Siswa
                    </button>

                    <a href="{{ route('students.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </form>
            @endif

        </div>
    </div>
</div>
@endsection
