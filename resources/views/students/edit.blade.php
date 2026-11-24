
@extends('layouts.dashboard')

@section('content')
<div class="container py-4">

    <h2>Edit Data Siswa</h2>
    <p class="text-muted">Perbarui informasi siswa.</p>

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

            <form action="{{ route('students.update', $student->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                @include('students.form')

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('students.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
