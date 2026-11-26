
@extends('layouts.dashboard')

@section('title', 'Data Kelas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Kelas</h3>
        <p class="text-muted mb-0">
            Kelola kelas dan wali kelas sekolah.
        </p>
    </div>

    <a href="{{ route('classes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kelas
    </a>
</div>

<div class="card content-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($classes as $class)
                        <tr>
                            <td>
                                {{ $classes->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $class->class_name }}
                            </td>

                            <td>
                                {{ $class->homeroomTeacher?->name ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $class->students_count }} siswa
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('classes.edit', $class) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('classes.destroy', $class) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data kelas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $classes->links() }}
    </div>
</div>

@endsection
